<?php

namespace App\Livewire\Admin;

use App\Models\Curriculum;
use App\Models\CurriculumStage;
use App\Models\Passage;
use App\Services\ContentFactory\PassageFactoryService;
use Flux\Flux;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

#[Title('Admin Studio — C-Test Content Factory')]
class Studio extends Component
{
    use WithPagination;

    public ?string $selectedCurriculumId = null;

    public ?string $selectedStageId = null;

    public string $topic = 'Ein Nachmittag im Café';

    public string $passageType = 'practice';

    public string $tier = 'tier_1';

    public int $targetGaps = 20;

    public ?array $lastResult = null;

    public string $statusFilter = 'all';

    public ?string $inspectPassageId = null;

    public function mount(): void
    {
        $curriculum = Curriculum::first();
        if ($curriculum) {
            $this->selectedCurriculumId = $curriculum->id;
            $stage = $curriculum->stages()->first();
            $this->selectedStageId = $stage?->id;
        }
    }

    public function updatedSelectedCurriculumId(?string $curriculumId): void
    {
        if ($curriculumId) {
            $stage = CurriculumStage::where('curriculum_id', $curriculumId)->orderBy('stage_number')->first();
            $this->selectedStageId = $stage?->id;
        } else {
            $this->selectedStageId = null;
        }
    }

    public function generatePassage(PassageFactoryService $factory): void
    {
        $this->validate([
            'selectedCurriculumId' => 'required|exists:curricula,id',
            'selectedStageId' => 'required|exists:curriculum_stages,id',
            'topic' => 'required|string|min:3|max:128',
            'passageType' => 'required|in:practice,stage_test,challenge',
            'tier' => 'required|in:tier_1,tier_2,tier_3',
            'targetGaps' => 'required|integer|min:3|max:30',
        ]);

        $stage = CurriculumStage::with('curriculum')->findOrFail($this->selectedStageId);

        try {
            $result = $factory->createPassage(
                stage: $stage,
                topic: $this->topic,
                passageType: $this->passageType,
                tier: $this->tier,
                targetGaps: $this->targetGaps
            );

            $this->lastResult = [
                'passage_id' => $result['passage']->id,
                'version_id' => $result['version']->id,
                'is_published' => $result['is_published'],
                'validation_passed' => $result['validation_passed'],
                'exception_flags' => $result['exception_flags'],
                'solved_text' => $result['version']->solved_text,
                'raw_text' => $result['version']->raw_text,
                'intact_sentence' => $result['version']->intact_sentence,
                'total_words' => $result['version']->total_words,
                'total_gaps' => $result['version']->total_gaps,
                'provider' => $result['audit_log']->provider,
                'model' => $result['audit_log']->model_identifier,
                'decision' => $result['audit_log']->publication_decision,
            ];

            if ($result['is_published']) {
                Flux::toast(variant: 'success', text: __('C-Test passage generated and auto-published successfully.'));
            } else {
                Flux::toast(variant: 'warning', text: __('C-Test passage generated but flagged for review: ').implode(', ', $result['exception_flags']));
            }
        } catch (Throwable $e) {
            Flux::toast(variant: 'danger', text: __('Generation failed: ').$e->getMessage());
        }
    }

    public function approvePassage(string $passageId): void
    {
        $passage = Passage::with('versions')->findOrFail($passageId);
        $passage->update(['lifecycle_status' => 'published']);

        $version = $passage->versions()->latest('version_number')->first();
        if ($version) {
            $version->update([
                'is_published' => true,
                'published_at' => now(),
            ]);
        }

        Flux::toast(variant: 'success', text: __('Passage approved and published.'));
    }

    public function rejectPassage(string $passageId): void
    {
        $passage = Passage::findOrFail($passageId);
        $passage->update(['lifecycle_status' => 'rejected']);

        $version = $passage->versions()->latest('version_number')->first();
        if ($version) {
            $version->update(['is_published' => false]);
        }

        Flux::toast(variant: 'info', text: __('Passage rejected.'));
    }

    public function inspectPassage(string $passageId): void
    {
        $this->inspectPassageId = $passageId;
    }

    public function closeInspection(): void
    {
        $this->inspectPassageId = null;
    }

    public function render()
    {
        $curricula = Curriculum::orderBy('title')->get();

        $stages = $this->selectedCurriculumId
            ? CurriculumStage::where('curriculum_id', $this->selectedCurriculumId)
                ->orderBy('stage_number')
                ->get()
            : collect();

        $passagesQuery = Passage::with(['curriculum', 'stage', 'versions.gaps', 'versions.auditLogs'])
            ->latest();

        if ($this->statusFilter === 'published') {
            $passagesQuery->where('lifecycle_status', 'published');
        } elseif ($this->statusFilter === 'flagged_review') {
            $passagesQuery->where('lifecycle_status', 'flagged_review');
        }

        $passages = $passagesQuery->paginate(8);

        $inspectingPassage = $this->inspectPassageId
            ? Passage::with(['curriculum', 'stage', 'versions.gaps', 'versions.auditLogs'])->find($this->inspectPassageId)
            : null;

        return view('livewire.admin.studio', [
            'curricula' => $curricula,
            'stages' => $stages,
            'passages' => $passages,
            'inspectingPassage' => $inspectingPassage,
        ])->layout('layouts.app', ['title' => __('Admin Studio — C-Test Content Factory')]);
    }
}
