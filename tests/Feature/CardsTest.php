<?php

namespace Tests\Feature;

use App\Models\CardProgress;
use App\Models\Carte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_is_public_but_modifications_and_game_require_login(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Créer ma première carte');
        $this->post(route('cards.store'), [])->assertRedirect(route('login'));
        $this->get(route('cards.create'))->assertRedirect(route('login'));
        $this->post(route('game.start'))->assertRedirect(route('login'));
    }

    public function test_cards_can_be_created_edited_and_deleted_and_are_shared(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $this->actingAs($first)->post(route('cards.store'), ['french' => 'Bonjour', 'italian' => 'Buongiorno', 'difficulty' => 'easy', 'unknown' => '0'])->assertRedirect(route('home'));
        $card = Carte::firstOrFail();
        $this->actingAs($second)->get(route('home'))->assertSee('Buongiorno');
        $this->put(route('cards.update', $card), ['french' => 'Salut', 'italian' => 'Ciao', 'difficulty' => 'hard', 'unknown' => '1'])->assertRedirect(route('home'));
        $this->assertDatabaseHas('cartes', ['french' => 'Salut', 'unknown' => true]);
        $this->assertDatabaseHas('card_progress', ['user_id' => $second->id, 'needs_review' => true]);
        $this->delete(route('cards.destroy', $card))->assertRedirect(route('home'));
        $this->assertDatabaseCount('cartes', 0);
        $this->assertDatabaseCount('card_progress', 0);
    }

    public function test_search_works_in_both_languages_after_three_characters_and_sorting_works(): void
    {
        Carte::factory()->create(['french' => 'Bonjour', 'italian' => 'Buongiorno', 'created_at' => now()->subDay()]);
        Carte::factory()->create(['french' => 'Merci', 'italian' => 'Grazie']);
        $this->get('/?q=Bon')->assertSee('Buongiorno')->assertDontSee('Grazie');
        $this->get('/?q=Gra')->assertSee('Merci')->assertDontSee('Buongiorno');
        $this->get('/?q=Gr')->assertSee('Buongiorno')->assertSee('Grazie');
        $this->get('/?sort=alpha')->assertSeeInOrder(['Bonjour', 'Merci']);
        $this->get('/?sort=date')->assertSeeInOrder(['Merci', 'Bonjour']);
        $this->withHeader('X-Flipit-Partial', '1')->get('/?q=Bon')->assertSee('Buongiorno')->assertDontSee('<!doctype html>', false);
    }

    public function test_invalid_input_is_rejected_and_card_text_is_escaped(): void
    {
        $this->actingAs(User::factory()->create())->post(route('cards.store'), ['french' => '', 'italian' => '', 'difficulty' => 'invalid'])->assertSessionHasErrors(['french', 'italian', 'difficulty']);
        Carte::factory()->create(['french' => '<script>alert(1)</script>']);
        $this->get(route('home'))->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_database_tables_use_the_flipit_prefix(): void
    {
        $tables = Schema::getTableListing(schemaQualified: false);
        $this->assertContains('flip_cartes', $tables);
        $this->assertContains('flip_users', $tables);
        $this->assertNotContains('users', $tables);
    }

    public function test_medium_is_rejected_and_difficulties_have_accessible_row_markers(): void
    {
        $this->actingAs(User::factory()->create())->post(route('cards.store'), [
            'french' => 'Le nez', 'italian' => 'Il naso', 'difficulty' => 'medium', 'unknown' => '0',
        ])->assertSessionHasErrors('difficulty');
        Carte::factory()->create(['difficulty' => 'easy']);
        Carte::factory()->create(['difficulty' => 'hard']);
        $this->get(route('home'))->assertSee('difficulty-easy')->assertSee('difficulty-hard')
            ->assertSee('Difficulté : Facile.')->assertSee('Difficulté : Difficile.');
        $this->get(route('cards.create'))->assertSee('Facile')->assertSee('Difficile')->assertDontSee('Moyen');
    }

    public function test_error_rate_is_personal_and_unknown_until_answers_are_counted(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $card = Carte::factory()->create();
        $legacy = CardProgress::create(['user_id' => $user->id, 'carte_id' => $card->id, 'last_result' => 'wrong']);
        $this->assertNull($legacy->fresh()->errorRate());
        $this->actingAs($user)->get(route('home'))->assertSee('Aucune réponse comptabilisée');
        $legacy->update(['answer_count' => 4, 'error_count' => 1]);
        CardProgress::create(['user_id' => $other->id, 'carte_id' => $card->id, 'answer_count' => 4, 'error_count' => 3]);
        $this->get(route('home'))->assertSee('25 %')->assertDontSee('75 %');
        $this->withHeader('X-Flipit-Partial', '1')->get(route('home'))->assertSee('25 %');
        $this->put(route('cards.update', $card), ['french' => $card->french, 'italian' => $card->italian, 'difficulty' => 'hard', 'unknown' => '1']);
        $this->assertSame(25, $legacy->fresh()->errorRate());
        $this->post(route('logout'));
        $this->get(route('home'))->assertDontSee('25 %')->assertDontSee('75 %');
    }

    public function test_error_sort_uses_personal_rates_and_keeps_unanswered_cards_last(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $none = Carte::factory()->create(['french' => 'Mot A sans réponse']);
        $low = Carte::factory()->create(['french' => 'Mot B faible']);
        $high = Carte::factory()->create(['french' => 'Mot C élevé']);
        $zero = Carte::factory()->create(['french' => 'Mot D zéro']);
        foreach ([[$low, 1, 4], [$high, 4, 5], [$zero, 0, 3]] as [$card, $errors, $answers]) {
            CardProgress::create(['user_id' => $user->id, 'carte_id' => $card->id, 'error_count' => $errors, 'answer_count' => $answers]);
        }
        CardProgress::create(['user_id' => $other->id, 'carte_id' => $none->id, 'error_count' => 5, 'answer_count' => 5]);
        $this->actingAs($user)->get('/?sort=errors_desc')->assertOk()->assertSeeInOrder([$high->french, $low->french, $zero->french, $none->french]);
        $this->get('/?sort=errors_asc')->assertOk()->assertSeeInOrder([$zero->french, $low->french, $high->french, $none->french]);
        $this->withHeader('X-Flipit-Partial', '1')->get('/?q=Mot&sort=errors_desc')->assertOk()->assertSeeInOrder([$high->french, $low->french, $zero->french, $none->french]);
        Carte::factory()->count(32)->create();
        $this->get('/?sort=errors_desc')->assertViewHas('cards', fn ($cards) => $cards->first()->id === $high->id && $cards->total() === 36);
        $this->post(route('logout'));
        $this->get('/?sort=errors_desc')->assertOk()->assertDontSee('error-sort-button');
    }

    public function test_alphabetical_sort_ignores_articles_before_paginating(): void
    {
        $words = ['le ventre', 'la bouche', 'les cheveux', 'l’os', "L'oreille", 'un bras', 'une dent', 'du sang', 'de la peau', 'de l’air', 'des yeux', 'La\u{00A0}main', 'leçon'];
        $words = array_map(fn ($word) => str_replace('\\u{00A0}', "\u{00A0}", $word), $words);
        foreach ($words as $word) {
            Carte::factory()->create(['french' => $word]);
        }
        $expected = ['de l’air', 'la bouche', 'un bras', 'les cheveux', 'une dent', 'leçon', "La\u{00A0}main", "L'oreille", 'l’os', 'de la peau', 'du sang', 'le ventre', 'des yeux'];
        $this->get('/?sort=alpha')->assertViewHas('cards', fn ($cards) => $cards->pluck('french')->all() === $expected);
        for ($i = 0; $i < 25; $i++) {
            Carte::factory()->create(['french' => 'un mot '.str_pad((string) $i, 2, '0', STR_PAD_LEFT)]);
        }
        $this->get('/?sort=alpha')->assertViewHas('cards', fn ($cards) => $cards->first()->french === 'de l’air' && $cards->total() === 38);
        $this->withHeader('X-Flipit-Partial', '1')->get('/?sort=alpha&q=ore')->assertSee("L'oreille");
    }
}
