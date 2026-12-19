<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carte extends Model
{
    use HasFactory;

    protected $fillable = ['french', 'italian', 'difficulty', 'unknown', 'last_used_at'];

    protected function casts(): array
    {
        return ['unknown' => 'boolean', 'last_used_at' => 'datetime'];
    }

    public function difficultyLabel(): string
    {
        return ['easy' => 'Facile', 'hard' => 'Difficile'][$this->difficulty];
    }

    public function scopeAlphabetical(Builder $query): Builder
    {
        $column = $query->getQuery()->getGrammar()->wrap($this->qualifyColumn('french'));
        $word = "TRIM(REPLACE({$column}, ?, ' '))";
        $cases = [];
        $bindings = [];
        foreach (['de la ', 'de l’', "de l'", 'les ', 'des ', 'une ', 'le ', 'la ', 'un ', 'du ', 'l’', "l'"] as $article) {
            $length = mb_strlen($article);
            $start = $length + 1;
            $cases[] = "WHEN LOWER(SUBSTR({$word}, 1, {$length})) = ? THEN LTRIM(SUBSTR({$word}, {$start}))";
            array_push($bindings, "\u{00A0}", $article, "\u{00A0}");
        }
        $bindings[] = "\u{00A0}";

        return $query->orderByRaw('CASE '.implode(' ', $cases)." ELSE {$word} END", $bindings)
            ->orderBy('french')->orderBy('id');
    }
}
