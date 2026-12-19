<?php

namespace App\Http\Controllers;

use App\Models\CardProgress;
use App\Models\Carte;
use App\Models\GameSession;
use App\Services\ReviewDeck;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GameController extends Controller
{
    public function start(Request $request, ReviewDeck $deck): RedirectResponse
    {
        $cards = $deck->forUser($request->user());
        if ($cards === []) {
            return redirect()->route('home')->with('status', 'Ajoutez une première carte pour commencer à jouer.');
        }
        $game = GameSession::create(['user_id' => $request->user()->id, 'deck' => $cards]);

        return redirect()->route('game.show', $game);
    }

    public function show(Request $request, GameSession $game): View|RedirectResponse
    {
        $this->authorizeGame($request, $game);
        if ($game->ended_at) {
            return redirect()->route('home');
        }
        $game = DB::transaction(function () use ($game): GameSession {
            $game = GameSession::whereKey($game->id)->lockForUpdate()->firstOrFail();
            $this->skipDeleted($game);

            return $game;
        });
        if ($game->deck === []) {
            return redirect()->route('home')->with('status', 'Il n’y a plus de cartes à réviser.');
        }

        return view('game', ['game' => $game, 'state' => $this->state($game)]);
    }

    public function reveal(Request $request, GameSession $game): JsonResponse
    {
        $this->authorizeGame($request, $game);
        $request->validate(['turn' => ['required', 'integer', 'min:0'], 'card_id' => ['required', 'integer']]);

        return DB::transaction(function () use ($request, $game): JsonResponse {
            $game = GameSession::whereKey($game->id)->lockForUpdate()->firstOrFail();
            $this->checkTurn($request, $game);
            $game->update(['revealed' => true]);

            return response()->json($this->state($game));
        });
    }

    public function answer(Request $request, GameSession $game, ReviewDeck $deck): JsonResponse
    {
        $this->authorizeGame($request, $game);
        $request->validate([
            'turn' => ['required', 'integer', 'min:0'], 'card_id' => ['required', 'integer'],
            'result' => ['required', Rule::in(['correct', 'wrong', 'unknown'])],
        ]);

        return DB::transaction(function () use ($request, $game, $deck): JsonResponse {
            $game = GameSession::whereKey($game->id)->lockForUpdate()->firstOrFail();
            $this->checkTurn($request, $game);
            $result = $request->string('result')->toString();
            abort_if($result !== 'unknown' && ! $game->revealed, 422, 'Retournez la carte avant de répondre.');
            $card = Carte::findOrFail($game->deck[0]);
            $progress = CardProgress::firstOrCreate(['user_id' => $request->user()->id, 'carte_id' => $card->id]);
            $progress->incrementEach(['answer_count' => 1, 'error_count' => $result !== 'correct' ? 1 : 0], [
                'learned_at' => $result === 'correct' ? $progress->learned_at : null,
                'needs_review' => $result !== 'correct', 'last_result' => $result, 'last_used_at' => now(),
            ]);
            $card->update(['unknown' => $result === 'unknown', 'last_used_at' => now()]);
            $remaining = array_slice($game->deck, 1);
            $existing = Carte::whereIn('id', $remaining)->pluck('id')->all();
            $remaining = array_values(array_intersect($remaining, $existing));
            if ($remaining === []) {
                $remaining = $deck->forUser($request->user());
            }
            $game->update([
                'deck' => $remaining, 'answered' => $game->answered + 1,
                'correct' => $game->correct + ($result === 'correct' ? 1 : 0), 'revealed' => false,
            ]);

            return response()->json(['next' => $this->state($game), 'translation' => $card->italian]);
        });
    }

    public function stop(Request $request, GameSession $game): JsonResponse
    {
        $this->authorizeGame($request, $game);

        return DB::transaction(function () use ($game): JsonResponse {
            $game = GameSession::whereKey($game->id)->lockForUpdate()->firstOrFail();
            if (! $game->ended_at) {
                $game->update(['ended_at' => now()]);
            }

            return response()->json([
                'answered' => $game->answered,
                'correct' => $game->answered >= 10 ? $game->correct : null,
                'score' => $game->answered >= 10 ? (int) round($game->correct / $game->answered * 100) : null,
            ]);
        });
    }

    private function authorizeGame(Request $request, GameSession $game): void
    {
        abort_unless($game->user_id === $request->user()->id, 403);
    }

    private function checkTurn(Request $request, GameSession $game): void
    {
        abort_if($game->ended_at !== null, 409, 'Cette session est terminée.');
        abort_unless($game->answered === $request->integer('turn') && ($game->deck[0] ?? null) === $request->integer('card_id'), 409, 'Cette carte a déjà été jouée. Rechargez la page.');
    }

    private function skipDeleted(GameSession $game): void
    {
        $existing = Carte::whereIn('id', $game->deck)->pluck('id')->all();
        $remaining = array_values(array_intersect($game->deck, $existing));
        if ($remaining !== $game->deck) {
            $game->update(['deck' => $remaining, 'revealed' => ($remaining[0] ?? null) === ($game->deck[0] ?? null) && $game->revealed]);
        }
    }

    private function state(GameSession $game): array
    {
        $card = Carte::find($game->deck[0] ?? null);

        return [
            'turn' => $game->answered, 'answered' => $game->answered, 'revealed' => $game->revealed,
            'card' => $card ? ['id' => $card->id, 'french' => $card->french, 'difficulty' => $card->difficultyLabel(), 'italian' => $game->revealed ? $card->italian : null] : null,
        ];
    }
}
