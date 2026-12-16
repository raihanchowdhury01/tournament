<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TournamentRoomDetail extends Model
{
    protected $fillable = [
        'tournament_id',
        'room_id',
        'room_password',
        'organizer_message',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'room_password' => 'encrypted',
            'published_at' => 'datetime',
        ];
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }
}