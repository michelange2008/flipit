<?php

namespace App\Services;

use App\Models\CardProgress;
use App\Models\Carte;
use App\Models\User;

class LearningDeck
{
    public function forUser(User $user): array
    {
        $progress = CardProgress::where('user_id', $user->id)->get()->keyBy('carte_id');

        return Carte::orderBy('id')->get()->filter(function (Carte $card) use ($progress): bool {
            $history = $progress->get($card->id);

            return $history?->learned_at === null
                && ($card->unknown || $history?->needs_review || $history?->error_count > 0);
        })->pluck('id')->all();
    }
}
