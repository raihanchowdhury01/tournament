<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tournament extends Model
{
    /**
     * Fields that can be mass assigned.
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'game',
        'mode',
        'map_mode',
        'total_match',
        'entry_fee',
        'prize_pool',
        'max_slots',
        'filled_slots',
        'start_at',
        'registration_deadline',
        'status',
        'description',
        'rules',
        'check_in_opens_at',
        'check_in_closes_at',

    ];

    /**
     * Attribute data types.
     */

    protected function casts(): array
    {
        return [
            'entry_fee' => 'decimal:2',
            'prize_pool' => 'decimal:2',
            'start_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'check_in_opens_at' => 'datetime',
            'check_in_closes_at' => 'datetime',
        ];
    }
    public function registrations(): HasMany
    {
        return $this->hasMany(TournamentRegistration::class);
    }

    public function approvedRegistrations(): HasMany
    {
        return $this->hasMany(TournamentRegistration::class)
            ->where('status', 'approved');
    }

    public function hasAvailableSlots(): bool
    {
        return $this->filled_slots < $this->max_slots;
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === 'published'
            && $this->hasAvailableSlots()
            && (
                !$this->registration_deadline
                || now()->lt($this->registration_deadline)
            )
            && (
                !$this->start_at
                || now()->lt($this->start_at)
            );
    }


    public function gameMatches()
    {
        return $this->hasMany(GameMatch::class);
    }


    public function scoringRules(): HasMany
    {
        return $this->hasMany(
            TournamentScoringRule::class,
            'tournament_id'
        );
    }

    public function scopeVisibleOnWebsite($query)
    {
        return $query->where('start_at', '>', now()->subHours(24));
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function roomDetail(): HasOne
    {
        return $this->hasOne(
            TournamentRoomDetail::class,
            'tournament_id'
        );
    }

    public function matchResults(): HasMany
    {
        return $this->hasMany(MatchResult::class);
    }

    public function getRouteKeyName(): string
    {
        return 'account_id';
    }
}
