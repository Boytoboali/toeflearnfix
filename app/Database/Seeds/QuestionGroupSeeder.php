<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class QuestionGroupSeeder extends Seeder
{
    public function run()
    {
        $data = [

            [
                'group_code' => 'SP1',
                'group_type' => 'structure',
                'title' => 'Structure Part 1',
                'description' => null,
                'difficulty' => 'easy',
                'is_active' => 1,
            ],

            [
                'group_code' => 'SP2',
                'group_type' => 'structure',
                'title' => 'Structure Part 2',
                'description' => null,
                'difficulty' => 'medium',
                'is_active' => 1,
            ],

            [
                'group_code' => 'WE1',
                'group_type' => 'written',
                'title' => 'Written Expression Part 1',
                'description' => null,
                'difficulty' => 'easy',
                'is_active' => 1,
            ],

            [
                'group_code' => 'WE2',
                'group_type' => 'written',
                'title' => 'Written Expression Part 2',
                'description' => null,
                'difficulty' => 'medium',
                'is_active' => 1,
            ],

            [
                'group_code' => 'RS',
                'group_type' => 'reading',
                'title' => 'Reading Strategies',
                'description' => null,
                'difficulty' => 'easy',
                'is_active' => 1,
            ],

            [
                'group_code' => 'RD',
                'group_type' => 'reading',
                'title' => 'Reading for Details',
                'description' => null,
                'difficulty' => 'medium',
                'is_active' => 1,
            ],

            [
                'group_code' => 'SC',
                'group_type' => 'listening',
                'title' => 'Short Conversation',
                'description' => null,
                'difficulty' => 'easy',
                'is_active' => 1,
            ],

            [
                'group_code' => 'LC',
                'group_type' => 'listening',
                'title' => 'Longer Conversation',
                'description' => null,
                'difficulty' => 'medium',
                'is_active' => 1,
            ],

            [
                'group_code' => 'TN',
                'group_type' => 'listening',
                'title' => 'Talks and Note Taking',
                'description' => null,
                'difficulty' => 'hard',
                'is_active' => 1,
            ],

        ];

        $this->db
            ->table('question_groups')
            ->insertBatch($data);
    }
}