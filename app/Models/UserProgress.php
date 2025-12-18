<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProgress extends Model
{
    protected $fillable = [
        'user_id',
        'lesson_id',
        'status',
        'xp_earned',
        'last_score',
        'started_at',
        'completed_at',
        'last_attempt_at',
    ];

    protected $casts = [
        'xp_earned' => 'integer',
        'last_score' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_attempt_at' => 'datetime',
    ];

    /**
     * Get the user that owns this progress record
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the lesson for this progress
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
