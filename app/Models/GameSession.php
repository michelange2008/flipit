<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    protected $fillable = ['user_id', 'deck', 'answered', 'correct', 'revealed', 'ended_at'];

    protected function casts(): array
    {
        return ['deck' => 'array', 'answered' => 'integer', 'correct' => 'integer', 'revealed' => 'boolean', 'ended_at' => 'datetime'];
    }
}
