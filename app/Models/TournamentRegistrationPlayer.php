<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TournamentRegistrationPlayer extends Model
{
    protected $table = 'tournament_registration_players';

    protected $fillable = [
        'tournament_registration_id',
        'user_id',
        'team_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Registration Relationship
    |--------------------------------------------------------------------------
    */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(
            TournamentRegistration::class,
            'tournament_registration_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | User Relationship
    |--------------------------------------------------------------------------
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Team Relationship
    |--------------------------------------------------------------------------
    */
    public function team(): BelongsTo
    {
        return $this->belongsTo(
            Team::class,
            'team_id'
        );
    }
}