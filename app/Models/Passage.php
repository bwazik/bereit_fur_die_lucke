<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Passage extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'curriculum_id',
        'curriculum_stage_id',
        'passage_type',
        'current_version',
        'lifecycle_status',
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

    /**
     * @return HasMany<PassageVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(PassageVersion::class)->orderByDesc('version_number');
    }

    /**
     * @return HasOne<PassageVersion, $this>
     */
    public function currentVersionRecord(): HasOne
    {
        return $this->hasOne(PassageVersion::class)->latestOfMany('version_number');
    }
}
