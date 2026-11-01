<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrammarNode extends Model
{
    use HasFactory;

    /**
     * The primary key type is string.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    protected $fillable = [
        'id',
        'category',
        'feature',
        'subrule',
        'cefr_level',
        'description',
    ];

    /**
     * @return BelongsToMany<CurriculumStage, $this>
     */
    public function stages(): BelongsToMany
    {
        return $this->belongsToMany(
            CurriculumStage::class,
            'curriculum_stage_grammar',
            'grammar_node_id',
            'curriculum_stage_id'
        )->withTimestamps();
    }

    /**
     * @return HasMany<Gap, $this>
     */
    public function gaps(): HasMany
    {
        return $this->hasMany(Gap::class, 'grammar_node_id');
    }

    /**
     * @return HasMany<LearnerGrammarProfile, $this>
     */
    public function learnerProfiles(): HasMany
    {
        return $this->hasMany(LearnerGrammarProfile::class, 'grammar_node_id');
    }
}
