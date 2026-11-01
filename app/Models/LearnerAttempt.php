<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearnerAttempt extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'passage_version_id',
        'mode',
        'score',
        'max_score',
        'percentage',
        'time_spent_seconds',
        'is_passed',
        'completed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'max_score' => 'integer',
            'percentage' => 'decimal:2',
            'time_spent_seconds' => 'integer',
            'is_passed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<PassageVersion, $this>
     */
    public function passageVersion(): BelongsTo
    {
        return $this->belongsTo(PassageVersion::class);
    }

    /**
     * @return HasMany<GapResponse, $this>
     */
    public function gapResponses(): HasMany
    {
        return $this->hasMany(GapResponse::class);
    }
}
