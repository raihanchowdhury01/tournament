<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User;
class WithdrawalRequest extends Model
{
    protected $fillable = [
        'wallet_id',
        'request_id',
        'amount',
        'payment_method',
        'account_name',
        'account_number',
        'bank_name',
        'branch_name',
        'account_type',
        'status',
        'processed_by',
        'admin_remarks',
        'payment_reference',
        'processed_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'processed_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
