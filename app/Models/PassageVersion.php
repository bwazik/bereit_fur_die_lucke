<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PassageVersion extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'passage_id',
        'version_number',
        'tier',
        'title',
        'raw_text',
        'solved_text',
        'intact_sentence',
        'total_words',
        'total_gaps',
        'is_published',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'total_words' => 'integer',
            'total_gaps' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Passage, $this>
     */
    public function passage(): BelongsTo
    {
        return $this->belongsTo(Passage::class);
    }

    /**
     * @return HasMany<Gap, $this>
     */
    public function gaps(): HasMany
    {
        return $this->hasMany(Gap::class)->orderBy('position');
    }

    /**
     * @return HasMany<PassageAuditLog, $this>
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(PassageAuditLog::class)->orderByDesc('created_at');
    }

    /**
     * @return HasMany<LearnerAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(LearnerAttempt::class);
    }
}
