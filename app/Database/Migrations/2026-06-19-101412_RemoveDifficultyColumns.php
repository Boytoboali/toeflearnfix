<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveDifficultyColumns extends Migration
{
    public function up()
    {
        $this->forge->dropColumn(
            'question_groups',
            'difficulty'
        );

        $this->forge->dropColumn(
            'question_bank',
            'difficulty'
        );

        $this->forge->dropColumn(
            'reading_passages',
            'difficulty'
        );

        $this->forge->dropColumn(
            'listening_sets',
            'difficulty'
        );
    }

    public function down()
    {
        $fields = [

            'difficulty' => [

                'type' => 'ENUM',
                'constraint' => [
                    'easy',
                    'medium',
                    'hard'
                ],
                'default' => 'medium',

            ]

        ];

        $this->forge->addColumn(
            'question_groups',
            $fields
        );

        $this->forge->addColumn(
            'question_bank',
            $fields
        );

        $this->forge->addColumn(
            'reading_passages',
            $fields
        );

        $this->forge->addColumn(
            'listening_sets',
            $fields
        );
    }
}