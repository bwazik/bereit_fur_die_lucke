<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearnerGrammarProfile extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'grammar_node_id',
        'total_attempts',
        'total_errors',
        'error_rate',
        'confidence_score',
        'status',
        'last_tested_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_attempts' => 'integer',
            'total_errors' => 'integer',
            'error_rate' => 'decimal:2',
            'confidence_score' => 'decimal:2',
            'last_tested_at' => 'datetime',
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
     * @return BelongsTo<GrammarNode, $this>
     */
    public function grammarNode(): BelongsTo
    {
        return $this->belongsTo(GrammarNode::class, 'grammar_node_id');
    }
}
