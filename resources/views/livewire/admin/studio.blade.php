<div class="flex flex-col gap-6 p-4 sm:p-6 lg:p-8">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-200 dark:border-zinc-700 pb-5">
        <div>
            <div class="flex items-center gap-2">
                <flux:heading level="1" size="xl">Admin Studio — C-Test Content Factory</flux:heading>
                <flux:badge size="sm" variant="success" icon="sparkles">AI + §6.1 Engine</flux:badge>
            </div>
            <flux:subheading size="sm" class="mt-1 text-zinc-500">
                Multi-provider passage generation (Gemini primary, Groq fallback) with deterministic validation and exception routing.
            </flux:subheading>
        </div>

        <div class="flex items-center gap-2">
            <flux:badge size="sm" variant="subtle" icon="cpu-chip">
                Gemini 2.5 Flash / Groq (120B & 27B)
            </flux:badge>
            <flux:badge size="sm" variant="pill" color="emerald">
                Auto-Publish Enabled (D-36)
            </flux:badge>
        </div>
    </div>

    <!-- Main Grid: Generator & Output -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Generator Controls Form (Left Column, 5 cols) -->
        <div class="lg:col-span-5 flex flex-col gap-5">
            <flux:card class="space-y-5">
                <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 pb-3">
                    <flux:heading level="2" size="lg" icon="cog-6-tooth">
                        Passage-Generator
                    </flux:heading>
                    <flux:text size="sm" class="text-zinc-500">D-28 Unabhängige Pfade</flux:text>
                </div>

                <form wire:submit.prevent="generatePassage" class="space-y-4">
                    <!-- Curriculum Selection -->
                    <flux:field>
                        <flux:label>Lehrplan / Curriculum</flux:label>
                        <flux:select wire:model.live="selectedCurriculumId" placeholder="Lehrplan auswählen...">
                            @foreach($curricula as $curriculum)
                                <flux:select.option value="{{ $curriculum->id }}">
                                    {{ $curriculum->title }} ({{ $curriculum->cefr_level }}) — {{ ucfirst($curriculum->type) }}
                                </flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:error name="selectedCurriculumId" />
                    </flux:field>

                    <!-- Stage Selection -->
                    <flux:field>
                        <flux:label>Stufe / Kapitel (Stage)</flux:label>
                        <flux:select wire:model="selectedStageId" placeholder="Stufe wählen...">
                            @foreach($stages as $stage)
                                <flux:select.option value="{{ $stage->id }}">
                                    Stufe {{ $stage->stage_number }}: {{ $stage->title }}
                                </flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:error name="selectedStageId" />
                    </flux:field>

                    <!-- Topic Input -->
                    <flux:field>
                        <flux:label>Thema / Topic</flux:label>
                        <flux:input wire:model="topic" placeholder="z.B. Ein Tag im Park, Mein erster Arbeitstag..." />
                        <flux:error name="topic" />
                    </flux:field>

                    <div class="grid grid-cols-2 gap-3">
                        <!-- Passage Type -->
                        <flux:field>
                            <flux:label>Passage-Typ</flux:label>
                            <flux:select wire:model="passageType">
                                <flux:select.option value="practice">Übung (Practice)</flux:select.option>
                                <flux:select.option value="stage_test">Stufentest (Stage Test)</flux:select.option>
                                <flux:select.option value="challenge">Challenge</flux:select.option>
                            </flux:select>
                        </flux:field>

                        <!-- Tier -->
                        <flux:field>
                            <flux:label>Schwierigkeitsstufe</flux:label>
                            <flux:select wire:model="tier">
                                <flux:select.option value="tier_1">Tier 1 (Guided)</flux:select.option>
                                <flux:select.option value="tier_2">Tier 2 (Standard)</flux:select.option>
                                <flux:select.option value="tier_3">Tier 3 (Exam Strict)</flux:select.option>
                            </flux:select>
                        </flux:field>
                    </div>

                    <!-- Target Gaps -->
                    <flux:field>
                        <flux:label>Ziel-Lückenanzahl (§6.1 Target Gaps)</flux:label>
                        <flux:input type="number" wire:model="targetGaps" min="3" max="30" />
                        <flux:error name="targetGaps" />
                    </flux:field>

                    <div class="pt-2">
                        <flux:button variant="primary" type="submit" class="w-full flex justify-center items-center gap-2" wire:loading.attr="disabled">
                            <span wire:loading.remove icon="sparkles">Passage generieren & validieren</span>
                            <span wire:loading class="flex items-center gap-2">
                                <flux:icon.arrow-path class="animate-spin size-4" /> Generiere & Validiere mit KI...
                            </span>
                        </flux:button>
                    </div>
                </form>
            </flux:card>
        </div>

        <!-- Latest Generation Preview / Results (Right Column, 7 cols) -->
        <div class="lg:col-span-7 flex flex-col gap-5">
            @if($lastResult)
                <flux:card class="space-y-4 border-2 {{ $lastResult['is_published'] ? 'border-emerald-500/30 bg-emerald-50/10' : 'border-amber-500/30 bg-amber-50/10' }}">
                    <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 pb-3">
                        <div class="flex items-center gap-2">
                            <flux:heading level="2" size="lg">Generierte Passage Vorschau</flux:heading>
                            @if($lastResult['is_published'])
                                <flux:badge size="sm" variant="success" icon="check-circle">Auto-Published</flux:badge>
                            @else
                                <flux:badge size="sm" variant="warning" icon="exclamation-triangle">In Review Queue</flux:badge>
                            @endif
                        </div>
                        <flux:text size="sm" class="text-zinc-500">
                            {{ $lastResult['provider'] }} ({{ $lastResult['model'] }})
                        </flux:text>
                    </div>

                    <!-- Authentic C-Test §6.1 Visualization -->
                    <div class="space-y-2">
                        <flux:label class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                            §6.1 Lückentext-Vorschau (Authentische Deletion)
                        </flux:label>
                        <div class="p-4 rounded-xl bg-zinc-900 text-zinc-100 font-mono text-sm leading-relaxed border border-zinc-800 shadow-inner">
                            <div class="text-amber-400 font-semibold mb-2">
                                [Intakter Satz 1]: {{ $lastResult['intact_sentence'] }}
                            </div>
                            <div class="mt-2 text-zinc-300">
                                {!! preg_replace('/([a-zA-Z\x{00C0}-\x{017F}]+)\[([a-zA-Z\x{00C0}-\x{017F}]+)\]/u', '<span class="font-bold text-white">$1</span><span class="inline-block px-1 mx-0.5 bg-indigo-600/60 text-indigo-200 rounded border border-indigo-400/40">$2</span>', e($lastResult['raw_text'])) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Metrics Grid -->
                    <div class="grid grid-cols-3 gap-3 pt-2 text-center">
                        <div class="p-3 bg-zinc-100 dark:bg-zinc-800/60 rounded-lg">
                            <div class="text-xs text-zinc-500">Wörter gesamt</div>
                            <div class="text-lg font-bold">{{ $lastResult['total_words'] }}</div>
                        </div>
                        <div class="p-3 bg-zinc-100 dark:bg-zinc-800/60 rounded-lg">
                            <div class="text-xs text-zinc-500">Lücken (§6.1)</div>
                            <div class="text-lg font-bold">{{ $lastResult['total_gaps'] }}</div>
                        </div>
                        <div class="p-3 bg-zinc-100 dark:bg-zinc-800/60 rounded-lg">
                            <div class="text-xs text-zinc-500">Entscheidung</div>
                            <div class="text-sm font-semibold truncate">{{ $lastResult['decision'] }}</div>
                        </div>
                    </div>

                    @if(!empty($lastResult['exception_flags']))
                        <div class="p-3 bg-amber-500/10 border border-amber-500/30 rounded-lg text-amber-600 dark:text-amber-400 text-xs space-y-1">
                            <div class="font-semibold flex items-center gap-1">
                                <flux:icon.exclamation-circle class="size-4" /> Ausnahme-Flags zur Überprüfung:
                            </div>
                            <ul class="list-disc pl-5">
                                @foreach($lastResult['exception_flags'] as $flag)
                                    <li>{{ $flag }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </flux:card>
            @else
                <flux:card class="flex flex-col items-center justify-center min-h-[340px] text-center border-dashed border-zinc-300 dark:border-zinc-700">
                    <flux:icon.sparkles class="size-12 text-zinc-400 mb-3" />
                    <flux:heading level="3" size="md">Bereit für die Passage-Generierung</flux:heading>
                    <flux:text size="sm" class="text-zinc-500 max-w-sm mt-1">
                        Wähle links Lehrplan, Kapitel und Thema aus und klicke auf "Passage generieren & validieren". Das System nutzt Gemini 2.5 Flash und schaltet bei 429 automatisch auf Groq (GPT-120B / Qwen) um.
                    </flux:text>
                </flux:card>
            @endif
        </div>
    </div>

    <!-- Passages Inventory & Review Queue Section -->
    <div class="mt-4 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <flux:heading level="2" size="lg">Passagen-Bestand & Review Queue</flux:heading>
                <flux:subheading size="sm" class="text-zinc-500">
                    Verwalte automatisch veröffentlichte Texte und geprüfte Ausnahmen.
                </flux:subheading>
            </div>

            <div class="flex items-center gap-2">
                <flux:button size="sm" variant="{{ $statusFilter === 'all' ? 'primary' : 'ghost' }}" wire:click="$set('statusFilter', 'all')">
                    Alle ({{ \App\Models\Passage::count() }})
                </flux:button>
                <flux:button size="sm" variant="{{ $statusFilter === 'published' ? 'primary' : 'ghost' }}" wire:click="$set('statusFilter', 'published')">
                    Veröffentlicht
                </flux:button>
                <flux:button size="sm" variant="{{ $statusFilter === 'flagged_review' ? 'primary' : 'ghost' }}" wire:click="$set('statusFilter', 'flagged_review')">
                    In Review ({{ \App\Models\Passage::where('lifecycle_status', 'flagged_review')->count() }})
                </flux:button>
            </div>
        </div>

        <flux:card class="overflow-x-auto p-0">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/80 border-b border-zinc-200 dark:border-zinc-700 text-zinc-500">
                    <tr>
                        <th class="py-3 px-4 font-semibold">Titel / Thema</th>
                        <th class="py-3 px-4 font-semibold">Lehrplan & Stufe</th>
                        <th class="py-3 px-4 font-semibold">Typ & Tier</th>
                        <th class="py-3 px-4 font-semibold">Lücken</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold text-right">Aktionen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($passages as $passage)
                        @php
                            $latestVersion = $passage->versions->first();
                        @endphp
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                            <td class="py-3 px-4 font-medium">
                                <div class="font-semibold">{{ $latestVersion?->title ?? 'Ohne Titel' }}</div>
                                <div class="text-xs text-zinc-500 truncate max-w-xs">{{ Str::limit($latestVersion?->solved_text, 60) }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-sm font-medium">{{ $passage->curriculum->title }}</div>
                                <div class="text-xs text-zinc-500">Stufe {{ $passage->stage->stage_number }}: {{ $passage->stage->title }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-xs font-semibold">{{ ucfirst($passage->passage_type) }}</div>
                                <div class="text-xs text-zinc-500">{{ strtoupper($latestVersion?->tier ?? 'tier_1') }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <flux:badge size="sm" variant="subtle">{{ $latestVersion?->total_gaps ?? 0 }} Gaps</flux:badge>
                            </td>
                            <td class="py-3 px-4">
                                @if($passage->lifecycle_status === 'published')
                                    <flux:badge size="sm" variant="success">Published</flux:badge>
                                @elseif($passage->lifecycle_status === 'flagged_review')
                                    <flux:badge size="sm" variant="warning">Flagged Review</flux:badge>
                                @else
                                    <flux:badge size="sm" variant="danger">{{ ucfirst($passage->lifecycle_status) }}</flux:badge>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-1">
                                <a href="{{ route('practice.show', $passage->id) }}" wire:navigate class="inline-flex items-center justify-center px-2 py-1 text-xs font-semibold rounded bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 hover:bg-indigo-100 transition-colors">
                                    Üben
                                </a>
                                <flux:button size="xs" variant="ghost" wire:click="inspectPassage('{{ $passage->id }}')">
                                    Details
                                </flux:button>
                                @if($passage->lifecycle_status === 'flagged_review')
                                    <flux:button size="xs" variant="primary" color="emerald" wire:click="approvePassage('{{ $passage->id }}')">
                                        Freigeben
                                    </flux:button>
                                    <flux:button size="xs" variant="danger" wire:click="rejectPassage('{{ $passage->id }}')">
                                        Ablehnen
                                    </flux:button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-zinc-500">
                                Keine Passagen für diesen Filter vorhanden. Generiere oben eine neue Passage!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-3 border-t border-zinc-200 dark:border-zinc-700">
                {{ $passages->links() }}
            </div>
        </flux:card>
    </div>

    <!-- Passage Detail & Linguistic Inspection Drawer / Modal -->
    @if($inspectingPassage)
        <flux:modal wire:model="inspectPassageId" class="max-w-3xl space-y-4">
            @php
                $v = $inspectingPassage->versions->first();
                $audit = $v?->auditLogs->first();
            @endphp
            <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-700 pb-3">
                <div>
                    <flux:heading level="2" size="lg">{{ $v?->title }}</flux:heading>
                    <flux:subheading size="sm">
                        {{ $inspectingPassage->curriculum->title }} &bull; Stufe {{ $inspectingPassage->stage->stage_number }} &bull; Version {{ $v?->version_number }}
                    </flux:subheading>
                </div>
                <flux:badge size="sm" variant="{{ $inspectingPassage->lifecycle_status === 'published' ? 'success' : 'warning' }}">
                    {{ ucfirst($inspectingPassage->lifecycle_status) }}
                </flux:badge>
            </div>

            <!-- Complete Solved Passage -->
            <div class="space-y-1">
                <flux:label class="text-xs font-semibold text-zinc-500 uppercase">Vollständiger Lösungstext</flux:label>
                <div class="p-3 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm leading-relaxed">
                    {{ $v?->solved_text }}
                </div>
            </div>

            <!-- Linguistic Gaps Breakdown -->
            <div class="space-y-2">
                <flux:label class="text-xs font-semibold text-zinc-500 uppercase">Linguistische Lücken & Grammatik-Diagnose ({{ $v?->gaps->count() }} Lücken)</flux:label>
                <div class="max-h-60 overflow-y-auto space-y-1.5 pr-1">
                    @foreach($v?->gaps as $gap)
                        <div class="flex items-center justify-between p-2 rounded bg-zinc-100 dark:bg-zinc-800/60 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-zinc-500 w-6">#{{ $gap->position }}</span>
                                <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $gap->stub }}<span class="text-indigo-500 font-bold underline">[{{ $gap->solution }}]</span></span>
                                <span class="text-zinc-500">({{ $gap->full_word }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($gap->grammar_node_id)
                                    <flux:badge size="xs" variant="subtle">{{ $gap->grammar_node_id }}</flux:badge>
                                @endif
                                @if(!empty($gap->context_metadata['pos']))
                                    <flux:badge size="xs" variant="pill">{{ $gap->context_metadata['pos'] }}</flux:badge>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Audit Trail & LLM Critique -->
            @if($audit)
                <div class="p-3 bg-zinc-100 dark:bg-zinc-800/80 rounded-lg text-xs space-y-1 border border-zinc-200 dark:border-zinc-700">
                    <div class="font-semibold flex items-center justify-between">
                        <span>Audit Log: {{ $audit->provider }} ({{ $audit->model_identifier }})</span>
                        <span class="text-zinc-500">{{ $audit->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="text-zinc-500">Entscheidung: <span class="font-medium text-zinc-800 dark:text-zinc-200">{{ $audit->publication_decision }}</span></div>
                    @if($audit->reviewer_notes)
                        <div class="text-zinc-600 dark:text-zinc-400 italic">"{{ $audit->reviewer_notes }}"</div>
                    @endif
                </div>
            @endif

            <div class="flex justify-end gap-2 pt-3 border-t border-zinc-200 dark:border-zinc-700">
                <flux:button variant="ghost" wire:click="closeInspection">Schließen</flux:button>
                @if($inspectingPassage->lifecycle_status === 'flagged_review')
                    <flux:button variant="primary" color="emerald" wire:click="approvePassage('{{ $inspectingPassage->id }}')">
                        Als gültig freigeben
                    </flux:button>
                @endif
            </div>
        </flux:modal>
    @endif
</div>
