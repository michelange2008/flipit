<?php

namespace App\Http\Controllers;

use App\Models\CardProgress;
use App\Models\Carte;
use App\Models\LearningSession;
use App\Services\LearningDeck;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function start(Request $request, LearningDeck $deck): RedirectResponse
    {
        $learning = LearningSession::create(['user_id' => $request->user()->id, 'deck' => $deck->forUser($request->user())]);

        return redirect()->route('learning.show', $learning);
    }

    public function show(Request $request, LearningSession $learning, LearningDeck $deck): View
    {
        $this->authorizeLearning($request, $learning);
        $state = DB::transaction(function () use ($request, $learning, $deck): array {
            $learning = LearningSession::whereKey($learning->id)->lockForUpdate()->firstOrFail();
            $remaining = array_values(array_intersect($learning->deck, $deck->forUser($request->user())));
            if ($remaining !== $learning->deck) {
                $learning->update([
                    'deck' => $remaining,
                    'revealed' => ($remaining[0] ?? null) === ($learning->deck[0] ?? null) && $learning->revealed,
                    'turn' => $learning->turn + 1,
                ]);
            }

            return $this->state($learning);
        });

        return view('learning', compact('learning', 'state'));
    }

    public function act(Request $request, LearningSession $learning, LearningDeck $deck): JsonResponse
    {
        $this->authorizeLearning($request, $learning);
        $request->validate([
            'turn' => ['required', 'integer', 'min:0'],
            'card_id' => ['required', 'integer'],
            'action' => ['required', Rule::in(['reveal', 'known', 'later'])],
        ]);

        return DB::transaction(function () use ($request, $learning, $deck): JsonResponse {
            $learning = LearningSession::whereKey($learning->id)->lockForUpdate()->firstOrFail();
            abort_unless($learning->turn === $request->integer('turn') && ($learning->deck[0] ?? null) === $request->integer('card_id'), 409, 'Cette carte a déjà changé. Rechargez la page.');
            $card = Carte::find($request->integer('card_id'));
            abort_unless($card, 409, 'Cette carte a été supprimée. Rechargez la page.');
            $action = $request->string('action')->toString();
            if ($action === 'reveal') {
                $learning->update(['revealed' => true]);
            } else {
                abort_unless($learning->revealed, 422, 'Affichez le français avant de répondre.');
                if ($action === 'known') {
                    CardProgress::updateOrCreate(
                        ['user_id' => $request->user()->id, 'carte_id' => $card->id],
                        ['learned_at' => now()]
                    );
                }
                $remaining = array_slice($learning->deck, 1);
                if ($action === 'later') {
                    $remaining[] = $card->id;
                }
                $remaining = array_values(array_intersect($remaining, $deck->forUser($request->user())));
                $learning->update(['deck' => $remaining, 'turn' => $learning->turn + 1, 'revealed' => false]);
            }

            return response()->json($this->state($learning));
        });
    }

    private function authorizeLearning(Request $request, LearningSession $learning): void
    {
        abort_unless($learning->user_id === $request->user()->id, 403);
    }

    private function state(LearningSession $learning): array
    {
        $card = Carte::find($learning->deck[0] ?? null);

        return [
            'turn' => $learning->turn, 'revealed' => $learning->revealed, 'remaining' => count($learning->deck),
            'card' => $card ? [
                'id' => $card->id, 'italian' => $card->italian,
                'french' => $learning->revealed ? $card->french : null,
                'difficulty' => $card->difficultyLabel(),
            ] : null,
        ];
    }
}
