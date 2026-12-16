<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchResultField extends Model
{
    protected $fillable = [
        'match_result_id',
        'title',
        'field_name',
        'field_type',
        'field_value',
    ];

    public function matchResult(): BelongsTo
    {
        return $this->belongsTo(
            MatchResult::class,
            'match_result_id'
        );
    }
}
