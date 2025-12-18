<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserWeeklyRanking extends Model
{
    protected $fillable = [
        'user_id',
        'week_year',
        'week_start',
        'week_end',
        'rank',
        'total_score',
        'questions_correct',
        'quiz_attempts',
    ];

    protected $casts = [
        'week_start' => 'datetime',
        'week_end' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
