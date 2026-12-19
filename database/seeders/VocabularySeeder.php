<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VocabularySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->call([
                HumanBodyCardsSeeder::class,
                HouseCardsSeeder::class,
            ]);
        });
    }
}
