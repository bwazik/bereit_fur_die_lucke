<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GapResponse extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'learner_attempt_id',
        'gap_id',
        'user_input',
        'is_correct',
        'observed_error_type',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<LearnerAttempt, $this>
     */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(LearnerAttempt::class, 'learner_attempt_id');
    }

    /**
     * @return BelongsTo<Gap, $this>
     */
    public function gap(): BelongsTo
    {
        return $this->belongsTo(Gap::class);
    }
}
