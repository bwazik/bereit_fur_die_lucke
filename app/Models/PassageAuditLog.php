<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassageAuditLog extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'passage_version_id',
        'provider',
        'model_identifier',
        'prompt_hash',
        'llm_critique',
        'validation_results',
        'publication_decision',
        'reviewer_notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'llm_critique' => 'array',
            'validation_results' => 'array',
        ];
    }

    /**
     * @return BelongsTo<PassageVersion, $this>
     */
    public function passageVersion(): BelongsTo
    {
        return $this->belongsTo(PassageVersion::class);
    }
}
