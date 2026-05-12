<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'plan',
        'is_admin',
        'reviews_this_month',
        'usage_reset_date',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
            'usage_reset_date'  => 'date',
        ];
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ResumeReview::class);
    }

    // Plan helpers

    public function planLabel(): string
    {
        return config("services.plans.{$this->plan}.label", 'Spark');
    }

    public function monthlyLimit(): ?int
    {
        return config("services.plans.{$this->plan}.limit");
    }

    public function isUnlimited(): bool
    {
        return $this->monthlyLimit() === null;
    }

    public function hasReachedLimit(): bool
    {
        if ($this->isUnlimited()) {
            return false;
        }

        $this->resetUsageIfNewMonth();
        return $this->reviews_this_month >= $this->monthlyLimit();
    }

    public function remainingReviews(): ?int
    {
        if ($this->isUnlimited()) {
            return null; // unlimited
        }

        $this->resetUsageIfNewMonth();
        return max(0, $this->monthlyLimit() - $this->reviews_this_month);
    }

    public function incrementUsage(): void
    {
        $this->resetUsageIfNewMonth();
        $this->increment('reviews_this_month');
    }

    private function resetUsageIfNewMonth(): void
    {
        $startOfMonth = now()->startOfMonth()->toDateString();

        if (!$this->usage_reset_date ||
            $this->usage_reset_date->toDateString() < $startOfMonth) {
            $this->update([
                'reviews_this_month' => 0,
                'usage_reset_date'   => $startOfMonth,
            ]);
            $this->refresh();
        }
    }
}