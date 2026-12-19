<?php

namespace Database\Seeders;

use App\Models\Carte;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodAndDrinksSeeder extends Seeder
{
    /**
     * Usage: php artisan db:seed --class=FoodAndDrinksSeeder --force
     * Vocabulary references:
     * https://fr.wikiversity.org/wiki/Italien/Vocabulaire/Alimentation
     * https://dante-learning.com/fr/nourriture-italien/
     * Easy/hard reflects resemblance between French and Italian words.
     * Existing cards and their learning history are preserved.
     */
    public function run(): void
    {
        $cards = [
            ['la pomme', 'la mela', 'hard'],
            ['la poire', 'la pera', 'easy'],
            ['la banane', 'la banana', 'easy'],
            ['l’orange', 'l’arancia', 'easy'],
            ['le citron', 'il limone', 'hard'],
            ['la mandarine', 'il mandarino', 'easy'],
            ['la clémentine', 'la clementina', 'easy'],
            ['la pêche', 'la pesca', 'hard'],
            ['l’abricot', 'l’albicocca', 'hard'],
            ['la prune', 'la prugna', 'easy'],
            ['la cerise', 'la ciliegia', 'hard'],
            ['la fraise', 'la fragola', 'hard'],
            ['la framboise', 'il lampone', 'hard'],
            ['la myrtille', 'il mirtillo', 'easy'],
            ['le raisin', 'l’uva', 'hard'],
            ['le melon', 'il melone', 'easy'],
            ['la pastèque', 'l’anguria', 'hard'],
            ['l’ananas', 'l’ananas', 'easy'],
            ['le kiwi', 'il kiwi', 'easy'],
            ['la noix', 'la noce', 'hard'],
            ['la tomate', 'il pomodoro', 'hard'],
            ['la pomme de terre', 'la patata', 'hard'],
            ['la carotte', 'la carota', 'easy'],
            ['la courgette', 'la zucchina', 'hard'],
            ['l’aubergine', 'la melanzana', 'hard'],
            ['le poivron', 'il peperone', 'hard'],
            ['le concombre', 'il cetriolo', 'hard'],
            ['l’oignon', 'la cipolla', 'hard'],
            ['l’ail', 'l’aglio', 'hard'],
            ['le poireau', 'il porro', 'hard'],
            ['le chou', 'il cavolo', 'hard'],
            ['le chou-fleur', 'il cavolfiore', 'hard'],
            ['le brocoli', 'il broccolo', 'easy'],
            ['les épinards', 'gli spinaci', 'hard'],
            ['la laitue', 'la lattuga', 'hard'],
            ['le champignon', 'il fungo', 'hard'],
            ['le haricot', 'il fagiolo', 'hard'],
            ['les petits pois', 'i piselli', 'hard'],
            ['la lentille', 'la lenticchia', 'easy'],
            ['le pois chiche', 'il cece', 'hard'],
            ['la viande', 'la carne', 'hard'],
            ['le bœuf', 'il manzo', 'hard'],
            ['le veau', 'il vitello', 'hard'],
            ['le porc', 'il maiale', 'hard'],
            ['le poulet', 'il pollo', 'easy'],
            ['la dinde', 'il tacchino', 'hard'],
            ['l’agneau', 'l’agnello', 'easy'],
            ['le jambon', 'il prosciutto', 'hard'],
            ['la saucisse', 'la salsiccia', 'hard'],
            ['le poisson', 'il pesce', 'hard'],
            ['le saumon', 'il salmone', 'easy'],
            ['le thon', 'il tonno', 'easy'],
            ['la sardine', 'la sardina', 'easy'],
            ['la crevette', 'il gambero', 'hard'],
            ['l’œuf', 'l’uovo / le uova', 'hard'],
            ['le lait', 'il latte', 'easy'],
            ['le fromage', 'il formaggio', 'easy'],
            ['le beurre', 'il burro', 'easy'],
            ['le yaourt', 'lo yogurt', 'easy'],
            ['la crème', 'la panna', 'hard'],
            ['le pain', 'il pane', 'easy'],
            ['le riz', 'il riso', 'easy'],
            ['les pâtes', 'la pasta', 'easy'],
            ['la farine', 'la farina', 'easy'],
            ['les céréales', 'i cereali', 'easy'],
            ['la pizza', 'la pizza', 'easy'],
            ['la soupe', 'la zuppa', 'hard'],
            ['la salade', 'l’insalata', 'easy'],
            ['le sandwich', 'il panino', 'hard'],
            ['l’omelette', 'l’omelette', 'easy'],
            ['le gâteau', 'la torta', 'hard'],
            ['le biscuit', 'il biscotto', 'easy'],
            ['le chocolat', 'il cioccolato', 'easy'],
            ['la glace (dessert)', 'il gelato', 'hard'],
            ['la confiture', 'la confettura', 'easy'],
            ['le sucre', 'lo zucchero', 'hard'],
            ['le sel', 'il sale', 'easy'],
            ['le poivre', 'il pepe', 'hard'],
            ['l’huile d’olive', 'l’olio d’oliva', 'easy'],
            ['le vinaigre', 'l’aceto', 'hard'],
            ['le miel', 'il miele', 'easy'],
            ['la moutarde', 'la senape', 'hard'],
            ['le basilic', 'il basilico', 'easy'],
            ['le persil', 'il prezzemolo', 'hard'],
            ['la cannelle', 'la cannella', 'easy'],
            ['l’eau', 'l’acqua', 'hard'],
            ['l’eau gazeuse', 'l’acqua frizzante', 'hard'],
            ['le café', 'il caffè', 'easy'],
            ['le thé', 'il tè', 'easy'],
            ['le chocolat chaud', 'la cioccolata calda', 'easy'],
            ['le jus de fruits', 'il succo di frutta', 'hard'],
            ['le jus d’orange', 'il succo d’arancia', 'hard'],
            ['la limonade', 'la limonata', 'easy'],
            ['la bière', 'la birra', 'easy'],
            ['le vin', 'il vino', 'easy'],
            ['le vin rouge', 'il vino rosso', 'easy'],
            ['le vin blanc', 'il vino bianco', 'easy'],
            ['le cidre', 'il sidro', 'easy'],
            ['la liqueur', 'il liquore', 'easy'],
            ['la tisane', 'la tisana', 'easy'],
        ];

        if (count($cards) !== 100 || count(array_unique(array_column($cards, 0))) !== 100) {
            throw new \LogicException('La sélection doit contenir exactement 100 mots distincts.');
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

        $this->command?->info($created.' cartes ajoutées ; '.(100 - $created).' déjà présentes.');
    }
}
