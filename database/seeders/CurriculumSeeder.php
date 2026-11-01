<?php

namespace Database\Seeders;

use App\Models\Curriculum;
use App\Models\CurriculumStage;
use App\Models\CurriculumVocabulary;
use App\Models\GrammarNode;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Core Grammar Nodes
        $grammarNodes = [
            [
                'id' => 'ART-NOM-DEF',
                'category' => 'Article',
                'feature' => 'Nominative Case',
                'subrule' => 'Definite Articles (der, die, das)',
                'cefr_level' => 'A1',
                'description' => 'Use definite articles der (masc), die (fem), das (neut) in nominative.',
            ],
            [
                'id' => 'ART-DAT-DEF',
                'category' => 'Article',
                'feature' => 'Dative Case',
                'subrule' => 'Definite Articles (dem, der, dem, den)',
                'cefr_level' => 'A1',
                'description' => 'Dative endings for definite articles.',
            ],
            [
                'id' => 'VERB-PRES-REG',
                'category' => 'Verb',
                'feature' => 'Present Tense',
                'subrule' => 'Regular Verb Conjugation (-e, -st, -t, -en)',
                'cefr_level' => 'A1',
                'description' => 'Regular present tense inflection endings.',
            ],
            [
                'id' => 'POSS-NOM',
                'category' => 'Pronoun',
                'feature' => 'Possessive Determiners',
                'subrule' => 'Nominative (mein, dein, sein, ihr)',
                'cefr_level' => 'A1',
                'description' => 'Possessive pronouns in the nominative case.',
            ],
        ];

        foreach ($grammarNodes as $node) {
            GrammarNode::firstOrCreate(['id' => $node['id']], $node);
        }

        // 2. Sovereign Curriculum: A1
        $sovereignA1 = Curriculum::firstOrCreate(
            ['slug' => 'sovereign-a1'],
            [
                'title' => 'Plattform Souverän — A1',
                'type' => 'platform_sovereign',
                'cefr_level' => 'A1',
                'description' => 'The platform sovereign curriculum spanning A1 fundamentals with strict cumulative ceiling controls.',
            ]
        );

        $sovereignStage1 = CurriculumStage::firstOrCreate(
            ['curriculum_id' => $sovereignA1->id, 'stage_number' => 1],
            ['title' => 'A1.1 — Begrüßung, Kennenlernen & Alltag', 'status' => 'active']
        );
        $sovereignStage1->grammarNodes()->syncWithoutDetaching(['ART-NOM-DEF', 'VERB-PRES-REG']);

        $sovereignStage2 = CurriculumStage::firstOrCreate(
            ['curriculum_id' => $sovereignA1->id, 'stage_number' => 2],
            ['title' => 'A1.2 — Familie, Beruf & Wohnen', 'status' => 'active']
        );
        $sovereignStage2->grammarNodes()->syncWithoutDetaching(['ART-NOM-DEF', 'POSS-NOM', 'VERB-PRES-REG']);

        // 3. Independent Curriculum: Netzwerk Neu A1
        $netzwerkA1 = Curriculum::firstOrCreate(
            ['slug' => 'netzwerk-neu-a1'],
            [
                'title' => 'Netzwerk Neu — A1',
                'type' => 'textbook',
                'cefr_level' => 'A1',
                'description' => 'Independent textbook path mirroring the official Klett Netzwerk Neu A1 progression.',
            ]
        );

        $netzwerkStage1 = CurriculumStage::firstOrCreate(
            ['curriculum_id' => $netzwerkA1->id, 'stage_number' => 1],
            ['title' => 'Kapitel 1: Guten Tag!', 'status' => 'active']
        );
        $netzwerkStage1->grammarNodes()->syncWithoutDetaching(['ART-NOM-DEF', 'VERB-PRES-REG']);

        $netzwerkStage2 = CurriculumStage::firstOrCreate(
            ['curriculum_id' => $netzwerkA1->id, 'stage_number' => 2],
            ['title' => 'Kapitel 2: Freunde, Kollegen und ich', 'status' => 'active']
        );
        $netzwerkStage2->grammarNodes()->syncWithoutDetaching(['ART-NOM-DEF', 'POSS-NOM']);

        // 4. Sample A1 Vocabularies
        $vocabSample = [
            ['curriculum_id' => $sovereignA1->id, 'stage_id' => $sovereignStage1->id, 'lemma' => 'Tag', 'article' => 'der', 'plural' => 'die Tage'],
            ['curriculum_id' => $sovereignA1->id, 'stage_id' => $sovereignStage1->id, 'lemma' => 'Morgen', 'article' => 'der', 'plural' => 'die Morgen'],
            ['curriculum_id' => $sovereignA1->id, 'stage_id' => $sovereignStage1->id, 'lemma' => 'Schule', 'article' => 'die', 'plural' => 'die Schulen'],
            ['curriculum_id' => $sovereignA1->id, 'stage_id' => $sovereignStage1->id, 'lemma' => 'Buch', 'article' => 'das', 'plural' => 'die Bücher'],
        ];

        foreach ($vocabSample as $v) {
            CurriculumVocabulary::firstOrCreate(
                ['curriculum_id' => $v['curriculum_id'], 'curriculum_stage_id' => $v['stage_id'], 'lemma' => $v['lemma']],
                [
                    'article' => $v['article'],
                    'plural' => $v['plural'],
                    'cefr_level' => 'A1',
                    'provenance' => 'Goethe-Zertifikat A1 Wortliste',
                ]
            );
        }
    }
}
