<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gap extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'passage_version_id',
        'position',
        'stub',
        'solution',
        'full_word',
        'grammar_node_id',
        'context_metadata',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'context_metadata' => 'array',
        ];
    }

    /**
     * @return BelongsTo<PassageVersion, $this>
     */
    public function passageVersion(): BelongsTo
    {
        return $this->belongsTo(PassageVersion::class);
    }

    /**
     * @return BelongsTo<GrammarNode, $this>
     */
    public function grammarNode(): BelongsTo
    {
        return $this->belongsTo(GrammarNode::class, 'grammar_node_id');
    }

    /**
     * @return HasMany<GapResponse, $this>
     */
    public function responses(): HasMany
    {
        return $this->hasMany(GapResponse::class);
    }
}
