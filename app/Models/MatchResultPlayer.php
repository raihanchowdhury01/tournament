<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class MatchResultPlayer extends Model
{
    protected $fillable = [
        'account_id',
        'match_result_id',
        'user_id',
        'player_account_id',
        'player_name',
        'in_game_name',
        'player_uid',
        'kills',
        'kill_points',
        'placement_points',
        'total_points',
    ];

    protected static function booted(): void
    {
        static::creating(function ($player) {
            if (!$player->account_id) {
                $player->account_id = (string) Str::ulid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'account_id';
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(
            MatchResult::class,
            'match_result_id'
        );
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
