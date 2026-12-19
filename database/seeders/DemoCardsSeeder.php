<?php

namespace Database\Seeders;

use App\Models\Carte;
use Illuminate\Database\Seeder;

class DemoCardsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Bonjour', 'Buongiorno', 'easy'],
            ['À bientôt', 'A presto', 'easy'],
            ['Merci beaucoup', 'Grazie mille', 'easy'],
            ['S’il vous plaît', 'Per favore', 'easy'],
            ['Comment allez-vous ?', 'Come sta?', 'hard'],
            ['Je voudrais un café', 'Vorrei un caffè', 'hard'],
            ['L’addition, s’il vous plaît', 'Il conto, per favore', 'hard'],
            ['Où est la gare ?', 'Dov’è la stazione?', 'hard'],
            ['Je ne comprends pas', 'Non capisco', 'easy'],
            ['Pouvez-vous répéter ?', 'Può ripetere?', 'hard'],
            ['J’ai hâte de partir', 'Non vedo l’ora di partire', 'hard'],
            ['Ça vaut la peine', 'Ne vale la pena', 'hard'],
        ] as [$french, $italian, $difficulty]) {
            Carte::firstOrCreate(['french' => $french], compact('italian', 'difficulty'));
        }
    }
}
