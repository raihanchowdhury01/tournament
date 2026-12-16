<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

/**
 * @property string|null $userType
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'account_id',
        'name',
        'userType',
        'email',
        'password',
        'in_game_name',
        'player_uid',
        'phone',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(
            Payment::class,
            'user_id'
        );
    }

    public function userSubscriptions(): HasMany
    {
        return $this->hasMany(
            UserSubscription::class,
            'user_id'
        );
    }

    // account id create function
    protected static function booted(): void
    {
        static::creating(function ($user) {

            do {
                $accountId = strtoupper(Str::random(6));
            } while (User::where('account_id', $accountId)->exists());

            $user->account_id = $accountId;
        });
    }


    // Organizations Owned by User
    public function ownedOrganizations(): BelongsToMany
    {
        return $this->organizations()
            ->wherePivot('role', 'owner');
    }
    public function tournaments(): HasMany
    {
        return $this->hasMany(Tournament::class, 'user_id', 'id');
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_user')
            ->withPivot(['id', 'role'])
            ->withTimestamps();
    }

    public function captainedTeams(): HasMany
    {
        return $this->hasMany(Team::class, 'captain_id');
    }
}
