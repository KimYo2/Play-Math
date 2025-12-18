<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAllTimeRanking extends Model
{
    protected $fillable = [
        'user_id',
        'rank',
        'total_score',
        'total_questions_correct',
        'total_questions_attempted',
        'quiz_attempts',
        'total_xp',
        'average_score',
    ];

    protected $casts = [
        'average_score' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
