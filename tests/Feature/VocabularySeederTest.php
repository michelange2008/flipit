<?php

namespace Tests\Feature;

use App\Models\Carte;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\VocabularySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VocabularySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_seeder_imports_the_150_cards_and_irregular_plurals(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('cartes', 150);
        $this->assertSame(53, Carte::where('difficulty', 'easy')->count());
        $this->assertSame(97, Carte::where('difficulty', 'hard')->count());
        $this->assertDatabaseHas('cartes', ['french' => 'le bras', 'italian' => 'il braccio / le braccia']);
        $this->assertDatabaseHas('cartes', ['french' => 'le mur', 'italian' => 'la parete', 'difficulty' => 'hard']);
        $this->assertDatabaseHas('cartes', ['french' => 'la porte', 'italian' => 'la porta', 'difficulty' => 'easy']);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('card_progress', 0);
    }

    public function test_repeated_import_preserves_existing_cards_and_personal_changes(): void
    {
        $custom = Carte::factory()->create(['french' => 'Un mot personnel']);
        $this->seed(VocabularySeeder::class);
        $arm = Carte::where('french', 'le bras')->firstOrFail();
        $door = Carte::where('french', 'la porte')->firstOrFail();
        $arm->update(['difficulty' => 'hard', 'unknown' => true]);
        $door->update(['italian' => 'la porta (entrée)', 'difficulty' => 'hard']);
        $lastUsed = now()->subDay()->startOfSecond();
        $door->update(['last_used_at' => $lastUsed]);
        $this->seed(VocabularySeeder::class);
        $this->assertDatabaseCount('cartes', 151);
        $this->assertDatabaseHas('cartes', ['id' => $custom->id, 'french' => 'Un mot personnel']);
        $this->assertDatabaseHas('cartes', ['id' => $arm->id, 'unknown' => true, 'difficulty' => 'hard']);
        $this->assertDatabaseHas('cartes', ['id' => $door->id, 'italian' => 'la porta (entrée)', 'difficulty' => 'hard']);
        $this->assertTrue($door->fresh()->last_used_at->equalTo($lastUsed));
    }
}
