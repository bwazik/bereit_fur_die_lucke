<div class="max-w-4xl mx-auto flex flex-col gap-6 p-4 sm:p-6 lg:p-8">
    <!-- Header Navigation & Info -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-zinc-200 dark:border-zinc-700 pb-4">
        <div>
            <div class="flex items-center gap-2">
                <flux:heading level="1" size="xl">{{ $version->title }}</flux:heading>
                <flux:badge size="sm" variant="{{ $version->tier === 'tier_1' ? 'subtle' : ($version->tier === 'tier_2' ? 'primary' : 'danger') }}">
                    {{ strtoupper($version->tier) }}
                </flux:badge>
            </div>
            <flux:subheading size="sm" class="mt-1 text-zinc-500">
                {{ $passage->curriculum->title }} &bull; Stufe {{ $passage->stage->stage_number }}: {{ $passage->stage->title }}
            </flux:subheading>
        </div>

        <div class="flex items-center gap-2">
            <flux:badge size="sm" variant="pill" icon="academic-cap">
                Mastery-Schwelle: 80% (D-27)
            </flux:badge>
            <a href="{{ route('admin.studio') }}" wire:navigate class="text-xs text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200">
                &larr; Zurück zum Studio
            </a>
        </div>
    </div>

    <!-- Evaluation Results Banner (when submitted) -->
    @if($isSubmitted && $evaluation)
        <flux:card class="border-2 {{ $evaluation['is_passed'] ? 'border-emerald-500/40 bg-emerald-500/10' : 'border-amber-500/40 bg-amber-500/10' }} p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="p-3 rounded-full {{ $evaluation['is_passed'] ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                        @if($evaluation['is_passed'])
                            <flux:icon.check class="size-6" />
                        @else
                            <flux:icon.x-mark class="size-6" />
                        @endif
                    </div>
                    <div>
                        <flux:heading level="2" size="lg">
                            {{ $evaluation['is_passed'] ? 'Meisterschaft erreicht!' : 'Noch nicht bestanden (80% benötigt)' }}
                        </flux:heading>
                        <flux:text size="sm" class="text-zinc-600 dark:text-zinc-400">
                            Ergebnis: <span class="font-bold text-zinc-900 dark:text-zinc-100">{{ $evaluation['correct_count'] }} von {{ $evaluation['total_gaps'] }} Lücken richtig</span> ({{ $evaluation['percentage'] }}%)
                        </flux:text>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <flux:button variant="ghost" size="sm" wire:click="resetExercise">
                        Wiederholen
                    </flux:button>
                </div>
            </div>
        </flux:card>
    @endif

    <!-- Interactive C-Test Exercise Card -->
    <flux:card class="p-6 sm:p-8 space-y-6">
        <!-- First Sentence: Highlighted Intact -->
        <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-900 dark:text-amber-200 text-base font-medium leading-relaxed">
            <span class="text-xs uppercase tracking-wider block font-bold text-amber-700 dark:text-amber-400 mb-1">
                Einführender Kontext (Vollständig intakt):
            </span>
            {{ $version->intact_sentence }}
        </div>

        <!-- Alternating Gapped Passage -->
        <form wire:submit.prevent="submit" class="space-y-6">
            <div class="text-base sm:text-lg leading-loose space-y-3 font-sans">
                @php
                    $gapsByPosition = $version->gaps->keyBy('position');
                @endphp

                <div class="flex flex-wrap items-baseline gap-x-1.5 gap-y-2 text-zinc-800 dark:text-zinc-100">
                    @foreach($version->gaps as $gap)
                        <span class="inline-flex items-baseline bg-zinc-100 dark:bg-zinc-800/80 px-2 py-1 rounded-md border border-zinc-200 dark:border-zinc-700">
                            <span class="font-bold text-zinc-900 dark:text-zinc-50">{{ $gap->stub }}</span>
                            @if(!$isSubmitted)
                                <input
                                    type="text"
                                    wire:model="inputs.{{ $gap->id }}"
                                    class="w-14 sm:w-16 px-1.5 py-0.5 ml-0.5 text-center font-mono font-semibold rounded bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                    placeholder="{{ str_repeat('_', mb_strlen($gap->solution, 'UTF-8')) }}"
                                    autocomplete="off"
                                    autocorrect="off"
                                    autocapitalize="off"
                                    spellcheck="false"
                                />
                            @else
                                @php
                                    $userVal = trim($inputs[$gap->id] ?? '');
                                    $isCorrect = $userVal === trim($gap->solution);
                                @endphp
                                <span class="ml-1 px-1.5 py-0.5 rounded font-mono text-sm font-semibold {{ $isCorrect ? 'bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-500/40' : 'bg-rose-500/20 text-rose-700 dark:text-rose-300 border border-rose-500/40' }}">
                                    @if($isCorrect)
                                        {{ $userVal }}
                                    @else
                                        <del class="opacity-70">{{ $userVal ?: '—' }}</del> <span class="underline font-bold">{{ $gap->solution }}</span>
                                    @endif
                                </span>
                            @endif
                        </span>
                    @endforeach
                </div>
            </div>

            @if(!$isSubmitted)
                <div class="pt-4 flex justify-end">
                    <flux:button variant="primary" type="submit" icon="arrow-right-circle">
                        Antworten auswerten (§6.1 Binärbewertung)
                    </flux:button>
                </div>
            @endif
        </form>
    </flux:card>

    <!-- Metalinguistic Error Diagnostics (when submitted) -->
    @if($isSubmitted)
        <flux:card class="p-6 space-y-4">
            <flux:heading level="3" size="md" icon="magnifying-glass">
                Linguistische Grammatik-Diagnose
            </flux:heading>
            <flux:text size="sm" class="text-zinc-500">
                Detaillierte Auswertung jeder Lücke zur Aktualisierung deines linguistischen Profils:
            </flux:text>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                @foreach($version->gaps as $gap)
                    @php
                        $userVal = trim($inputs[$gap->id] ?? '');
                        $isCorrect = $userVal === trim($gap->solution);
                    @endphp
                    <div class="p-3 rounded-lg border {{ $isCorrect ? 'border-emerald-500/30 bg-emerald-500/5' : 'border-rose-500/30 bg-rose-500/5' }} flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-zinc-500">#{{ $gap->position }}</span>
                            <span class="font-semibold ml-1">{{ $gap->full_word }}</span>
                            <div class="text-zinc-500 text-[11px] mt-0.5">
                                Stub: <span class="font-mono">{{ $gap->stub }}</span> | Lösung: <span class="font-mono font-bold">{{ $gap->solution }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            @if($isCorrect)
                                <flux:badge size="xs" variant="success">Richtig (+1)</flux:badge>
                            @else
                                <flux:badge size="xs" variant="danger">Falsch (0)</flux:badge>
                            @endif
                            @if($gap->grammar_node_id)
                                <div class="text-[10px] text-zinc-500 mt-1 font-mono">{{ $gap->grammar_node_id }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </flux:card>
    @endif
</div>
