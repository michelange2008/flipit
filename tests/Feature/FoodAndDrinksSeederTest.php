<?php

namespace Tests\Feature;

use App\Models\Carte;
use Database\Seeders\FoodAndDrinksSeeder;
use Database\Seeders\VocabularySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoodAndDrinksSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_adds_100_distinct_cards_with_articles_and_two_difficulties(): void
    {
        $this->seed(FoodAndDrinksSeeder::class);
        $this->assertDatabaseCount('cartes', 100);
        $cards = Carte::all();
        $this->assertCount(100, $cards->pluck('french')->unique());
        foreach ($cards as $card) {
            $this->assertMatchesRegularExpression('/^(le |la |les |l’)/u', $card->french);
            $this->assertMatchesRegularExpression('/^(il |lo |la |i |gli |le |l’)/u', $card->italian);
            $this->assertContains($card->difficulty, ['easy', 'hard']);
        }
        $this->assertDatabaseHas('cartes', ['french' => 'la carotte', 'italian' => 'la carota', 'difficulty' => 'easy']);
        $this->assertDatabaseHas('cartes', ['french' => 'la pomme', 'italian' => 'la mela', 'difficulty' => 'hard']);
        $this->assertDatabaseHas('cartes', ['french' => 'l’œuf', 'italian' => 'l’uovo / le uova']);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('card_progress', 0);
    }

    public function test_it_can_be_repeated_without_overwriting_existing_cards(): void
    {
        $card = Carte::factory()->create(['french' => 'la pomme', 'italian' => 'la mela (fruit)', 'difficulty' => 'easy', 'unknown' => true, 'last_used_at' => now()->subDay()]);
        $before = $card->fresh()->getAttributes();
        $this->seed(FoodAndDrinksSeeder::class);
        $this->seed(FoodAndDrinksSeeder::class);
        $this->assertDatabaseCount('cartes', 100);
        $this->assertSame($before, $card->fresh()->getAttributes());
    }

    public function test_it_has_no_overlap_with_the_body_and_house_vocabulary(): void
    {
        $this->seed(VocabularySeeder::class);
        $this->seed(FoodAndDrinksSeeder::class);
        $this->assertDatabaseCount('cartes', 250);
    }
}
