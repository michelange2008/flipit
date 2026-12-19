<?php

namespace Database\Seeders;

use App\Models\Carte;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HouseCardsSeeder extends Seeder
{
    /**
     * Vocabulary checked using FichesVocabulaire and Goethe-Verlag:
     * https://fichesvocabulaire.com/liste-vocabulaire-italien-pdf-la-maison
     * https://www.goethe-verlag.com/book2/_VOCAB/FR/FRIT/32.HTM
     * Difficulty follows the resemblance between the French and Italian words.
     */
    public function run(): void
    {
        $cards = [
            ['la maison', 'la casa', 'hard'],
            ['l’appartement', 'l’appartamento', 'easy'],
            ['la pièce', 'la stanza', 'hard'],
            ['l’entrée', 'l’ingresso', 'hard'],
            ['le couloir', 'il corridoio', 'hard'],
            ['le salon', 'il soggiorno', 'hard'],
            ['la salle à manger', 'la sala da pranzo', 'hard'],
            ['la cuisine', 'la cucina', 'easy'],
            ['la chambre', 'la camera', 'easy'],
            ['la salle de bains', 'il bagno', 'hard'],
            ['les toilettes', 'il gabinetto', 'hard'],
            ['le bureau (pièce)', 'lo studio', 'hard'],
            ['la buanderie', 'la lavanderia', 'hard'],
            ['la cave', 'la cantina', 'hard'],
            ['le grenier', 'la soffitta', 'hard'],
            ['le garage', 'il garage', 'easy'],
            ['le balcon', 'il balcone', 'easy'],
            ['la terrasse', 'la terrazza', 'easy'],
            ['le jardin', 'il giardino', 'easy'],
            ['l’escalier', 'la scala', 'hard'],
            ['la marche d’escalier', 'il gradino', 'hard'],
            ['l’étage', 'il piano', 'hard'],
            ['le rez-de-chaussée', 'il pianterreno', 'hard'],
            ['la porte', 'la porta', 'easy'],
            ['la fenêtre', 'la finestra', 'easy'],
            ['le mur', 'la parete', 'hard'],
            ['le plafond', 'il soffitto', 'hard'],
            ['le sol', 'il pavimento', 'hard'],
            ['le toit', 'il tetto', 'hard'],
            ['la cheminée', 'il camino', 'easy'],
            ['la clé', 'la chiave', 'hard'],
            ['la serrure', 'la serratura', 'easy'],
            ['la poignée', 'la maniglia', 'hard'],
            ['la sonnette', 'il campanello', 'hard'],
            ['le volet', 'la persiana', 'hard'],
            ['le rideau', 'la tenda', 'hard'],
            ['le store', 'la tenda a rullo', 'hard'],
            ['la prise électrique', 'la presa elettrica', 'easy'],
            ['l’interrupteur', 'l’interruttore', 'easy'],
            ['l’ampoule', 'la lampadina', 'hard'],
            ['la table', 'il tavolo', 'hard'],
            ['la chaise', 'la sedia', 'hard'],
            ['le fauteuil', 'la poltrona', 'hard'],
            ['le canapé', 'il divano', 'hard'],
            ['le tabouret', 'lo sgabello', 'hard'],
            ['l’armoire', 'l’armadio', 'easy'],
            ['la commode', 'il comò', 'easy'],
            ['l’étagère', 'lo scaffale', 'hard'],
            ['la bibliothèque (meuble)', 'la libreria', 'hard'],
            ['le bureau (meuble)', 'la scrivania', 'hard'],
            ['le lit', 'il letto', 'hard'],
            ['le matelas', 'il materasso', 'easy'],
            ['l’oreiller', 'il guanciale', 'hard'],
            ['le drap', 'il lenzuolo', 'hard'],
            ['la couverture', 'la coperta', 'hard'],
            ['la couette', 'il piumone', 'hard'],
            ['le coussin', 'il cuscino', 'easy'],
            ['le tapis', 'il tappeto', 'easy'],
            ['le miroir', 'lo specchio', 'hard'],
            ['la lampe', 'la lampada', 'easy'],
            ['le tableau', 'il quadro', 'hard'],
            ['l’horloge', 'l’orologio', 'easy'],
            ['le réveil', 'la sveglia', 'hard'],
            ['le cintre', 'la gruccia', 'hard'],
            ['le tiroir', 'il cassetto', 'hard'],
            ['le four', 'il forno', 'easy'],
            ['le four à micro-ondes', 'il forno a microonde', 'easy'],
            ['le réfrigérateur', 'il frigorifero', 'easy'],
            ['le congélateur', 'il congelatore', 'easy'],
            ['le lave-vaisselle', 'la lavastoviglie', 'hard'],
            ['le lave-linge', 'la lavatrice', 'hard'],
            ['l’évier', 'il lavello', 'hard'],
            ['le robinet', 'il rubinetto', 'easy'],
            ['l’aspirateur', 'l’aspirapolvere', 'easy'],
            ['le balai', 'la scopa', 'hard'],
            ['la poubelle', 'il bidone della spazzatura', 'hard'],
            ['l’assiette', 'il piatto', 'hard'],
            ['le verre', 'il bicchiere', 'hard'],
            ['la tasse', 'la tazza', 'easy'],
            ['le bol', 'la ciotola', 'hard'],
            ['le couteau', 'il coltello', 'hard'],
            ['la fourchette', 'la forchetta', 'easy'],
            ['la cuillère', 'il cucchiaio', 'hard'],
            ['la petite cuillère', 'il cucchiaino', 'hard'],
            ['les couverts', 'le posate', 'hard'],
            ['la casserole', 'la casseruola', 'easy'],
            ['la poêle', 'la padella', 'hard'],
            ['le couvercle', 'il coperchio', 'hard'],
            ['la louche', 'il mestolo', 'hard'],
            ['la spatule', 'la spatola', 'easy'],
            ['le fouet (ustensile)', 'la frusta', 'hard'],
            ['la passoire', 'lo scolapasta', 'hard'],
            ['la râpe à fromage', 'la grattugia', 'hard'],
            ['la planche à découper', 'il tagliere', 'hard'],
            ['le rouleau à pâtisserie', 'il matterello', 'hard'],
            ['le tire-bouchon', 'il cavatappi', 'hard'],
            ['l’ouvre-boîte', 'l’apriscatole', 'hard'],
            ['la nappe', 'la tovaglia', 'hard'],
            ['la serviette de table', 'il tovagliolo', 'hard'],
            ['la théière', 'la teiera', 'easy'],
        ];

        if (count($cards) !== 100 || count(array_unique(array_column($cards, 0))) !== 100) {
            throw new \LogicException('La sélection doit contenir 100 mots distincts.');
        }

        $created = DB::transaction(function () use ($cards): int {
            $created = 0;
            foreach ($cards as [$french, $italian, $difficulty]) {
                $card = Carte::firstOrCreate(['french' => $french], [
                    'italian' => $italian, 'difficulty' => $difficulty, 'unknown' => false,
                ]);
                $created += (int) $card->wasRecentlyCreated;
            }
            $persisted = Carte::whereIn('french', array_column($cards, 0))->get()->keyBy('french');
            foreach ($cards as [$french, $italian, $difficulty]) {
                $card = $persisted->get($french);
                if (! $card || $card->italian !== $italian || $card->difficulty !== $difficulty) {
                    throw new \RuntimeException('Carte existante différente à examiner : '.$french);
                }
            }

            return $created;
        });

        $this->command?->info($created.' cartes ajoutées ; '.(100 - $created).' déjà présentes.');
        $persisted = Carte::whereIn('french', array_column($cards, 0))->get();
        $this->command?->info('Vérification en base : '.$persisted->count().' cartes, '.$persisted->where('difficulty', 'easy')->count().' faciles, '.$persisted->where('difficulty', 'hard')->count().' difficiles.');
    }
}
