<?php

namespace Tests\Feature;

use App\Models\CardProgress;
use App\Models\Carte;
use App\Models\GameSession;
use App\Models\LearningSession;
use App\Models\User;
use App\Services\LearningDeck;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_unknown_or_error_cards_not_already_learned_are_selected_for_this_user(): void
    {
        $user = User::factory()->create();
        $unknown = Carte::factory()->create(['unknown' => true]);
        $wrong = Carte::factory()->create(['unknown' => false]);
        $review = Carte::factory()->create(['unknown' => false]);
        $known = Carte::factory()->create(['unknown' => true]);
        $other = Carte::factory()->create(['unknown' => false]);
        Carte::factory()->create(['unknown' => false]);
        CardProgress::create(['user_id' => $user->id, 'carte_id' => $wrong->id, 'error_count' => 1, 'answer_count' => 2]);
        CardProgress::create(['user_id' => $user->id, 'carte_id' => $review->id, 'needs_review' => true]);
        CardProgress::create(['user_id' => $user->id, 'carte_id' => $known->id, 'learned_at' => now()]);
        CardProgress::create(['user_id' => User::factory()->create()->id, 'carte_id' => $other->id, 'error_count' => 1]);
        $this->assertSame([$unknown->id, $wrong->id, $review->id], app(LearningDeck::class)->forUser($user));
    }

    public function test_reveal_and_known_persist_without_changing_game_statistics(): void
    {
        $user = User::factory()->create();
        $card = Carte::factory()->create(['unknown' => true, 'french' => 'le fromage', 'italian' => 'il formaggio']);
        $progress = CardProgress::create(['user_id' => $user->id, 'carte_id' => $card->id, 'answer_count' => 4, 'error_count' => 2, 'needs_review' => true]);
        $this->actingAs($user)->post(route('learning.start'))->assertRedirect();
        $learning = LearningSession::firstOrFail();
        $this->get(route('learning.show', $learning))->assertOk()->assertSee('il formaggio')->assertDontSee('le fromage');
        $payload = ['card_id' => $card->id, 'turn' => 0];
        $this->postJson(route('learning.act', $learning), $payload + ['action' => 'known'])->assertUnprocessable();
        $this->postJson(route('learning.act', $learning), $payload + ['action' => 'reveal'])->assertOk()->assertJsonPath('card.french', 'le fromage');
        $this->get(route('learning.show', $learning))->assertSee('le fromage')->assertSee('Je connais ce mot');
        $this->postJson(route('learning.act', $learning), $payload + ['action' => 'known'])->assertOk()->assertJsonPath('card', null)->assertJsonPath('remaining', 0);
        $this->postJson(route('learning.act', $learning), $payload + ['action' => 'known'])->assertConflict();
        $progress->refresh();
        $this->assertNotNull($progress->learned_at);
        $this->assertSame(4, $progress->answer_count);
        $this->assertSame(2, $progress->error_count);
        $this->assertTrue($progress->needs_review);
        $this->assertSame([], app(LearningDeck::class)->forUser($user));
        $this->post(route('learning.start'));
        $this->get(route('learning.show', LearningSession::latest('id')->first()))->assertSee('Tout est à jour !');
    }

    public function test_later_rotates_cards_and_does_not_record_an_error(): void
    {
        $user = User::factory()->create();
        $first = Carte::factory()->create(['unknown' => true]);
        $second = Carte::factory()->create(['unknown' => true]);
        $this->actingAs($user)->post(route('learning.start'));
        $learning = LearningSession::firstOrFail();
        $payload = ['card_id' => $first->id, 'turn' => 0];
        $this->postJson(route('learning.act', $learning), $payload + ['action' => 'reveal'])->assertOk();
        $this->postJson(route('learning.act', $learning), $payload + ['action' => 'later'])->assertOk()->assertJsonPath('card.id', $second->id)->assertJsonPath('card.french', null);
        $this->assertSame([$second->id, $first->id], $learning->fresh()->deck);
        $this->assertDatabaseCount('card_progress', 0);
    }

    public function test_empty_decks_deleted_cards_and_access_control(): void
    {
        $this->post(route('learning.start'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->post(route('learning.start'));
        $empty = LearningSession::firstOrFail();
        $this->get(route('learning.show', $empty))->assertOk()->assertSee('Tout est à jour !');
        $card = Carte::factory()->create(['unknown' => true]);
        $this->post(route('learning.start'));
        $learning = LearningSession::latest('id')->first();
        $card->delete();
        $this->postJson(route('learning.act', $learning), ['turn' => 0, 'card_id' => $card->id, 'action' => 'reveal'])->assertConflict();
        $this->get(route('learning.show', $learning))->assertOk()->assertSee('Tout est à jour !');
        $this->actingAs(User::factory()->create())->get(route('learning.show', $learning))->assertForbidden();
        $this->postJson(route('learning.act', $learning), [])->assertForbidden();
    }

    public function test_new_game_error_makes_a_learned_card_eligible_again(): void
    {
        $user = User::factory()->create();
        $card = Carte::factory()->create();
        $progress = CardProgress::create(['user_id' => $user->id, 'carte_id' => $card->id, 'learned_at' => now()]);
        $this->actingAs($user)->post(route('game.start'));
        $game = GameSession::firstOrFail();
        $payload = ['card_id' => $card->id, 'turn' => 0];
        $this->postJson(route('game.reveal', $game), $payload)->assertOk();
        $this->postJson(route('game.answer', $game), $payload + ['result' => 'correct'])->assertOk();
        $this->assertNotNull($progress->fresh()->learned_at);
        $this->postJson(route('game.answer', $game), ['card_id' => $card->id, 'turn' => 1, 'result' => 'unknown'])->assertOk();
        $this->assertNull($progress->fresh()->learned_at);
        $this->assertSame([$card->id], app(LearningDeck::class)->forUser($user));
    }
}
