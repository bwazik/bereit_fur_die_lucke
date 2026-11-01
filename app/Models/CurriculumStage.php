<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumStage extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'curriculum_id',
        'stage_number',
        'title',
        'status',
    ];

    /**
     * @return BelongsTo<Curriculum, $this>
     */
    public function curriculum(): BelongsTo
    {
        return $this->belongsTo(Curriculum::class);
    }

    /**
     * @return BelongsToMany<GrammarNode, $this>
     */
    public function grammarNodes(): BelongsToMany
    {
        return $this->belongsToMany(
            GrammarNode::class,
            'curriculum_stage_grammar',
            'curriculum_stage_id',
            'grammar_node_id'
        )->withTimestamps();
    }

    /**
     * @return HasMany<CurriculumVocabulary, $this>
     */
    public function vocabularies(): HasMany
    {
        return $this->hasMany(CurriculumVocabulary::class);
    }

    /**
     * @return HasMany<Passage, $this>
     */
    public function passages(): HasMany
    {
        return $this->hasMany(Passage::class);
    }
}
