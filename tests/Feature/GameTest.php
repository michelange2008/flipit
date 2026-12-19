<?php

namespace Tests\Feature;

use App\Models\CardProgress;
use App\Models\Carte;
use App\Models\GameSession;
use App\Models\User;
use App\Services\ReviewDeck;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_and_wrong_cards_then_difficulty_then_oldest_come_first(): void
    {
        $user = User::factory()->create();
        $easy = Carte::factory()->create(['difficulty' => 'easy']);
        $recentHard = Carte::factory()->create(['difficulty' => 'hard']);
        CardProgress::create(['user_id' => $user->id, 'carte_id' => $recentHard->id, 'last_used_at' => now()]);
        $hard = Carte::factory()->create(['difficulty' => 'hard']);
        $unknown = Carte::factory()->create(['difficulty' => 'easy', 'unknown' => true]);
        $wrong = Carte::factory()->create(['difficulty' => 'hard']);
        CardProgress::create(['user_id' => $user->id, 'carte_id' => $wrong->id, 'needs_review' => true, 'last_result' => 'wrong']);
        $this->assertSame([$wrong->id, $unknown->id, $hard->id, $recentHard->id, $easy->id], app(ReviewDeck::class)->forUser($user));
    }

    public function test_answer_requires_reveal_and_duplicate_submission_does_not_change_score(): void
    {
        $user = User::factory()->create();
        $card = Carte::factory()->create();
        $this->actingAs($user)->post(route('game.start'));
        $game = GameSession::firstOrFail();
        $payload = ['card_id' => $card->id, 'turn' => 0];
        $this->postJson(route('game.answer', $game), $payload + ['result' => 'correct'])->assertUnprocessable();
        $this->postJson(route('game.reveal', $game), $payload)->assertOk()->assertJsonPath('card.italian', $card->italian);
        $this->postJson(route('game.answer', $game), $payload + ['result' => 'correct'])->assertOk()->assertJsonPath('next.answered', 1)->assertJsonPath('next.card.italian', null);
        $this->postJson(route('game.answer', $game), $payload + ['result' => 'correct'])->assertConflict();
        $this->assertSame(1, $game->fresh()->correct);
        $this->assertNotNull($card->fresh()->last_used_at);
        $this->assertDatabaseHas('card_progress', ['carte_id' => $card->id, 'needs_review' => false, 'answer_count' => 1, 'error_count' => 0]);
    }

    public function test_unknown_shows_translation_and_does_not_repeat_before_the_end_of_the_round(): void
    {
        $this->actingAs(User::factory()->create());
        $first = Carte::factory()->create(['difficulty' => 'hard']);
        $second = Carte::factory()->create(['difficulty' => 'easy']);
        $this->post(route('game.start'));
        $game = GameSession::firstOrFail();
        $this->postJson(route('game.answer', $game), ['card_id' => $first->id, 'turn' => 0, 'result' => 'unknown'])->assertOk()->assertJsonPath('translation', $first->italian)->assertJsonPath('next.card.id', $second->id);
        $this->assertSame(0, $game->fresh()->correct);
        $this->assertDatabaseHas('card_progress', ['carte_id' => $first->id, 'needs_review' => true, 'answer_count' => 1, 'error_count' => 1]);
    }

    public function test_score_only_appears_from_ten_answers_and_counts_wrong_and_unknown(): void
    {
        $this->actingAs(User::factory()->create());
        $card = Carte::factory()->create();
        $this->post(route('game.start'));
        $game = GameSession::firstOrFail();
        for ($i = 0; $i < 10; $i++) {
            $payload = ['card_id' => $card->id, 'turn' => $i];
            $result = $i < 7 ? 'correct' : ($i === 7 ? 'wrong' : 'unknown');
            if ($result !== 'unknown') {
                $this->postJson(route('game.reveal', $game), $payload)->assertOk();
            }
            $this->postJson(route('game.answer', $game), $payload + ['result' => $result])->assertOk();
        }
        $this->assertDatabaseHas('card_progress', ['carte_id' => $card->id, 'answer_count' => 10, 'error_count' => 3]);
        $this->get(route('home'))->assertSee('30 %');
        $this->postJson(route('game.stop', $game))->assertOk()->assertJson(['answered' => 10, 'correct' => 7, 'score' => 70]);
        $this->postJson(route('game.answer', $game), ['card_id' => $card->id, 'turn' => 10, 'result' => 'unknown'])->assertConflict();
        $this->post(route('game.start'));
        $short = GameSession::latest('id')->first();
        $this->postJson(route('game.stop', $short))->assertJsonPath('score', null);
    }

    public function test_another_user_cannot_access_or_change_a_game(): void
    {
        Carte::factory()->create();
        $this->actingAs(User::factory()->create())->post(route('game.start'));
        $game = GameSession::firstOrFail();
        $this->actingAs(User::factory()->create())->get(route('game.show', $game))->assertForbidden();
        $this->postJson(route('game.stop', $game))->assertForbidden();
        $this->postJson(route('game.answer', $game), [])->assertForbidden();
    }

    public function test_empty_deck_and_deletions_during_play_are_handled(): void
    {
        $this->actingAs(User::factory()->create())->post(route('game.start'))->assertRedirect(route('home'));
        $first = Carte::factory()->create(['difficulty' => 'hard']);
        $second = Carte::factory()->create();
        $this->post(route('game.start'));
        $game = GameSession::firstOrFail();
        $first->delete();
        $this->get(route('game.show', $game))->assertOk();
        $this->assertSame([$second->id], $game->fresh()->deck);
        $second->delete();
        $this->get(route('game.show', $game))->assertRedirect(route('home'));
    }
}
