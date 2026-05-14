<?php

namespace App\Models;

use App\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeReview extends Model
{
    protected $fillable = [
        'user_id',
        'job_title',
        'job_description',
        'resume_filename',
        'resume_text',
        'analysis',
        'overall_score',
        'status',
        'error_message',
        'tokens_used',
    ];

    protected $casts = [
        'analysis' => 'array', // auto encode/decode JSON
        'status'   => ReviewStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isComplete(): bool 
    {
        return $this->status === ReviewStatus::Completed;
    }

    /**
     * Returns Tailwind color name based on score.
     * Used in blade: text-{{ $review->scoreColor() }}-600
     */
    public function scoreColor(): string 
    {
        return match(true) {
            $this->overall_score >= 80 => 'green',
            $this->overall_score >= 60 => 'yellow',
            default                    => 'red',
        };
    }

    public function scoreLabel(): string
    {
        return match(true) {
            $this->overall_score >= 80 => 'Strong',
            $this->overall_score >= 60 => 'Good',
            $this->overall_score >= 40 => 'Needs Work',
            default                    => 'Weak',
        };
    }
}
