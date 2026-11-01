<?php

namespace Database\Seeders;

use App\Models\Curriculum;
use App\Models\CurriculumStage;
use App\Models\Gap;
use App\Models\Passage;
use App\Models\PassageAuditLog;
use App\Models\PassageVersion;
use App\Services\CTest\CTestEngine;
use Illuminate\Database\Seeder;

class PassageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $engine = new CTestEngine;

        // Ensure curricula and stages exist
        $sovereignA1 = Curriculum::where('slug', 'sovereign-a1')->first();
        if (! $sovereignA1) {
            $this->call(CurriculumSeeder::class);
            $sovereignA1 = Curriculum::where('slug', 'sovereign-a1')->first();
        }

        $stage1 = CurriculumStage::where('curriculum_id', $sovereignA1->id)->where('stage_number', 1)->first();
        $stage2 = CurriculumStage::where('curriculum_id', $sovereignA1->id)->where('stage_number', 2)->first();

        $passagesData = [
            // Stage 1 Passage 1: Begrüßung im Café
            [
                'stage_id' => $stage1->id,
                'title' => 'Guten Tag im Café Einstein',
                'passage_type' => 'practice',
                'tier' => 'tier_1',
                'topic' => 'Kaffeehaus-Dialog',
                'text' => 'Guten Tag und herzlich willkommen im Café Einstein. Wir ha___ sehr gu___ Kaffee u___ frischen Ku___. Viele Men___ kommen je___ Morgen hie___, um Zei___ zu le___ und mi___ Freunden z___ sprechen. D___ Kellner bri___ die Spei___ und fra___ freundlich na___ den Wün___. Alles i___ ruhig u___ sehr ange___.',
                // Solved text:
                // Guten Tag und herzlich willkommen im Café Einstein.
                // Wir haben sehr guten Kaffee und frischen Kuchen.
                // Viele Menschen kommen jeden Morgen hierher, um Zeitung zu lesen und mit Freunden zu sprechen.
                // Der Kellner bringt die Speisekarte und fragt freundlich nach den Wünschen.
                // Alles ist ruhig und sehr angenehm.
                'solved_text' => 'Guten Tag und herzlich willkommen im Café Einstein. Wir haben sehr guten Kaffee und frischen Kuchen. Viele Menschen kommen jeden Morgen hierher, um Zeitung zu lesen und mit Freunden zu sprechen. Der Kellner bringt die Speisekarte und fragt freundlich nach den Wünschen. Alles ist ruhig und sehr angenehm.',
                'target_gaps' => 15,
            ],
            // Stage 1 Passage 2: Mein erster Deutschkurs
            [
                'stage_id' => $stage1->id,
                'title' => 'Mein erster Deutschkurs in Berlin',
                'passage_type' => 'practice',
                'tier' => 'tier_2',
                'topic' => 'Sprachschule',
                'solved_text' => 'Heute beginnt mein neuer Deutschkurs in der Sprachschule. Wir lernen viele Wörter und machen einfache Übungen. Der Lehrer erklärt die Grammatik geduldig und schreibt Beispiele an die Tafel. Alle Teilnehmer kommen aus verschiedenen Ländern und wollen schnell Deutsch lernen. Am Nachmittag üben wir Dialoge zu zweit.',
                'target_gaps' => 18,
            ],
            // Stage 2 Passage 1: Wohnen in München
            [
                'stage_id' => $stage2->id,
                'title' => 'Eine neue Wohnung in München',
                'passage_type' => 'practice',
                'tier' => 'tier_1',
                'topic' => 'Wohnungssuche',
                'solved_text' => 'Lisa sucht eine helle Wohnung im Zentrum von München. Die Miete ist ziemlich hoch, aber die Lage ist perfekt. In der Nähe gibt es eine U-Bahn-Station, zwei Supermärkte und einen großen Park. Ihre Freunde helfen ihr beim Umzug und tragen schwere Kartons in den dritten Stock. Am Abend feiern alle zusammen in der Küche.',
                'target_gaps' => 20,
            ],
        ];

        foreach ($passagesData as $pData) {
            $solved = $pData['solved_text'];
            $result = $engine->generate($solved, $pData['target_gaps']);

            $passage = Passage::create([
                'curriculum_id' => $sovereignA1->id,
                'curriculum_stage_id' => $pData['stage_id'],
                'passage_type' => $pData['passage_type'],
                'current_version' => 1,
                'lifecycle_status' => 'published',
            ]);

            $version = PassageVersion::create([
                'passage_id' => $passage->id,
                'version_number' => 1,
                'tier' => $pData['tier'],
                'title' => $pData['title'],
                'raw_text' => $result->bracketedText,
                'solved_text' => $solved,
                'intact_sentence' => $result->intactSentence,
                'total_words' => $result->totalWords,
                'total_gaps' => $result->totalGaps,
                'is_published' => true,
                'published_at' => now(),
            ]);

            foreach ($result->gaps as $gapDto) {
                Gap::create([
                    'passage_version_id' => $version->id,
                    'position' => $gapDto->position,
                    'stub' => $gapDto->stub,
                    'solution' => $gapDto->solution,
                    'full_word' => $gapDto->fullWord,
                    'grammar_node_id' => 'ART-NOM-DEF',
                    'context_metadata' => ['pos' => 'lexical'],
                ]);
            }

            PassageAuditLog::create([
                'passage_version_id' => $version->id,
                'provider' => 'gemini',
                'model_identifier' => 'gemini-2.5-flash',
                'prompt_hash' => hash('sha256', $solved),
                'llm_critique' => ['score' => 96, 'linguistic_flags' => []],
                'validation_results' => ['passed' => true, 'gap_count' => $result->totalGaps],
                'publication_decision' => 'auto_published',
                'reviewer_notes' => 'Authentic verified seed passage',
            ]);
        }
    }
}
