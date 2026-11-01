<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumVocabulary extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'curriculum_id',
        'curriculum_stage_id',
        'lemma',
        'article',
        'plural',
        'cefr_level',
        'provenance',
    ];

    /**
     * @return BelongsTo<Curriculum, $this>
     */
    public function curriculum(): BelongsTo
    {
        return $this->belongsTo(Curriculum::class);
    }

    /**
     * @return BelongsTo<CurriculumStage, $this>
     */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(CurriculumStage::class, 'curriculum_stage_id');
    }
}
