<?php

namespace App\Services\CTest;

class GapDto
{
    /**
     * @param  array<string, mixed>  $contextMetadata
     */
    public function __construct(
        public int $position,
        public string $stub,
        public string $solution,
        public string $fullWord,
        public ?string $grammarNodeId = null,
        public array $contextMetadata = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'position' => $this->position,
            'stub' => $this->stub,
            'solution' => $this->solution,
            'full_word' => $this->fullWord,
            'grammar_node_id' => $this->grammarNodeId,
            'context_metadata' => $this->contextMetadata,
        ];
    }
}
