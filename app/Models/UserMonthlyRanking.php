<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMonthlyRanking extends Model
{
    protected $fillable = [
        'user_id',
        'month_year',
        'month_start',
        'month_end',
        'rank',
        'total_score',
        'questions_correct',
        'quiz_attempts',
    ];

    protected $casts = [
        'month_start' => 'datetime',
        'month_end' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
