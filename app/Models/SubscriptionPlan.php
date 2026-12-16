<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'price',
        'duration_months',
        'features',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_months' => 'integer',
            'features' => 'array',
            'status' => 'boolean',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(
            UserSubscription::class
        );
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            Payment::class,
            'subscription_plan_id'
        );
    }

    public function userSubscriptions(): HasMany
    {
        return $this->hasMany(
            UserSubscription::class,
            'subscription_plan_id'
        );
    }


    protected static function booted(): void
    {
        static::creating(function ($plan) {
            if (empty($plan->slug)) {
                $plan->slug = Str::slug($plan->name);
            }
        });
    }
}
