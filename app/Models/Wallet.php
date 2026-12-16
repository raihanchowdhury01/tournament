<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        // 'balance',
        // 'locked_balance',
        'currency',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
            'locked_balance' => 'decimal:2',
        ];
    }

    // Wallet belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    

    // Wallet transactions
    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    
    // Withdrawal requests
    public function withdrawals(): HasMany
    {
        return $this->hasMany(WithdrawalRequest::class);
    }
}


