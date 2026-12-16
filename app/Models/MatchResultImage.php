<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchResultImage extends Model
{
    protected $fillable = [
        'match_result_id',
        'image_path',
    ];

    public function result(): BelongsTo
    {
        return $this->belongsTo(
            MatchResult::class,
            'match_result_id'
        );
    }
}