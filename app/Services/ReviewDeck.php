<?php

namespace App\Services;

use App\Models\CardProgress;
use App\Models\Carte;
use App\Models\User;

class ReviewDeck
{
    /** @return list<int> */
    public function forUser(User $user): array
    {
        $progress = CardProgress::where('user_id', $user->id)->get()->keyBy('carte_id');

        return Carte::all()->sort(function (Carte $a, Carte $b) use ($progress): int {
            $priority = function (Carte $card) use ($progress): array {
                $result = $progress->get($card->id);

                return [
                    ($result?->needs_review ?? $card->unknown) ? 0 : 1,
                    ['hard' => 0, 'easy' => 1][$card->difficulty],
                    $result?->last_used_at?->getTimestamp() ?? 0,
                    $card->id,
                ];
            };

            return $priority($a) <=> $priority($b);
        })->pluck('id')->values()->all();
    }
}
