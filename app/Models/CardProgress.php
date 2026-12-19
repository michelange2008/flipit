<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardProgress extends Model
{
    protected $table = 'card_progress';

    protected $fillable = ['user_id', 'carte_id', 'needs_review', 'last_result', 'last_used_at', 'answer_count', 'error_count'];

    protected function casts(): array
    {
        return ['needs_review' => 'boolean', 'last_used_at' => 'datetime', 'answer_count' => 'integer', 'error_count' => 'integer'];
    }

    public function errorRate(): ?int
    {
        return $this->answer_count > 0 ? (int) round(100 * $this->error_count / $this->answer_count) : null;
    }
}
