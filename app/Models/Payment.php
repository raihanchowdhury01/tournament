<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'team_id',
        'subscription_plan_id',
        'tournament_id',
        'payment_type',
        'slot_reserved',
        'registration_status',
        'amount',
        'payment_method',
        'bkash_payment_id',
        'transaction_id',
        'merchant_invoice_number',
        'status',
        'paid_at',
        'wallet_credited_at',
        'gateway_response',
        'payer_account',
        'payer_name',
    ];

    protected function casts(): array
    {
        return [
            'slot_reserved' => 'boolean',
            'gateway_response' => 'array',
            'paid_at' => 'datetime',
            'wallet_credited_at' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(
            SubscriptionPlan::class,
            'subscription_plan_id'
        );
    }

    public function subscriptionPlan()
    {
        return $this->belongsTo(
            SubscriptionPlan::class,
            'subscription_plan_id'
        );
    }

    public function userSubscription(): HasOne
    {
        return $this->hasOne(
            UserSubscription::class,
            'payment_id'
        );
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class, 'tournament_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
