<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningSession extends Model
{
    protected $fillable = ['user_id', 'deck', 'turn', 'revealed'];

    protected function casts(): array
    {
        return ['deck' => 'array', 'turn' => 'integer', 'revealed' => 'boolean'];
    }
}
