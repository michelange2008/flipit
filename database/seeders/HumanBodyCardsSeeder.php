<?php

namespace Database\Seeders;

use App\Models\Carte;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HumanBodyCardsSeeder extends Seeder
{
    /**
     * Translations checked against:
     * https://fichesvocabulaire.com/corps-humain-italien-pdf
     * https://fr.speaklanguages.com/italien/vocabulaire/le-corps-humain
     * Difficulty reflects French/Italian resemblance, not anatomical complexity.
     */
    public function run(): void
    {
        $cards = [
            ['la tête', 'la testa', 'hard'],
            ['le visage', 'il viso', 'easy'],
            ['les cheveux', 'i capelli', 'hard'],
            ['le front', 'la fronte', 'easy'],
            ['l’œil', 'l’occhio', 'hard'],
            ['l’oreille', 'l’orecchio / le orecchie', 'hard'],
            ['le nez', 'il naso', 'hard'],
            ['la bouche', 'la bocca', 'hard'],
            ['la lèvre', 'il labbro / le labbra', 'hard'],
            ['la dent', 'il dente', 'easy'],
            ['la langue', 'la lingua', 'easy'],
            ['la joue', 'la guancia', 'hard'],
            ['le menton', 'il mento', 'easy'],
            ['le cou', 'il collo', 'hard'],
            ['la gorge', 'la gola', 'hard'],
            ['l’épaule', 'la spalla', 'hard'],
            ['le bras', 'il braccio / le braccia', 'easy'],
            ['le coude', 'il gomito', 'hard'],
            ['le poignet', 'il polso', 'hard'],
            ['la main', 'la mano', 'easy'],
            ['le doigt', 'il dito / le dita', 'hard'],
            ['le pouce', 'il pollice', 'hard'],
            ['l’ongle', 'l’unghia', 'hard'],
            ['la poitrine', 'il petto', 'hard'],
            ['le dos', 'la schiena', 'hard'],
            ['le ventre', 'la pancia', 'hard'],
            ['le nombril', 'l’ombelico', 'hard'],
            ['la hanche', 'l’anca', 'hard'],
            ['la jambe', 'la gamba', 'hard'],
            ['la cuisse', 'la coscia', 'hard'],
            ['le genou', 'il ginocchio / le ginocchia', 'hard'],
            ['le mollet', 'il polpaccio', 'hard'],
            ['la cheville', 'la caviglia', 'hard'],
            ['le pied', 'il piede', 'easy'],
            ['le talon', 'il tallone', 'easy'],
            ['la peau', 'la pelle', 'hard'],
            ['l’os', 'l’osso / le ossa', 'easy'],
            ['le muscle', 'il muscolo', 'easy'],
            ['le cœur', 'il cuore', 'easy'],
            ['le cerveau', 'il cervello', 'easy'],
            ['le poumon', 'il polmone', 'easy'],
            ['le foie', 'il fegato', 'hard'],
            ['le rein', 'il rene', 'easy'],
            ['l’estomac', 'lo stomaco', 'easy'],
            ['l’intestin', 'l’intestino', 'easy'],
            ['le sang', 'il sangue', 'easy'],
            ['la veine', 'la vena', 'easy'],
            ['l’artère', 'l’arteria', 'easy'],
            ['le nerf', 'il nervo', 'easy'],
            ['le squelette', 'lo scheletro', 'easy'],
        ];

        if (count($cards) !== 50 || count(array_unique(array_column($cards, 0))) !== 50) {
            throw new \LogicException('La sélection doit contenir exactement 50 mots français distincts.');
        }

        $created = DB::transaction(function () use ($cards): int {
            $created = 0;
            foreach ($cards as [$french, $italian, $difficulty]) {
                $card = Carte::firstOrCreate(['french' => $french], [
                    'italian' => $italian,
                    'difficulty' => $difficulty,
                    'unknown' => false,
                ]);
                $created += (int) $card->wasRecentlyCreated;
            }

            return $created;
        });

        $persisted = Carte::whereIn('french', array_column($cards, 0))->get();
        if ($persisted->count() !== 50) {
            throw new \RuntimeException('Le nombre de cartes importées ne correspond pas à la sélection.');
        }

        $this->command?->info($created.' cartes ajoutées ; '.(50 - $created).' déjà présentes.');
        $this->command?->info('Sélection en base : '.$persisted->where('difficulty', 'easy')->count().' faciles, '.$persisted->where('difficulty', 'hard')->count().' difficiles.');
    }
}
