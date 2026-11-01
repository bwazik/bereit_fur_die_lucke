<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curriculum extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'cefr_level',
        'description',
    ];

    /**
     * @return HasMany<CurriculumStage, $this>
     */
    public function stages(): HasMany
    {
        return $this->hasMany(CurriculumStage::class)->orderBy('stage_number');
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
