<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAssessmentAnswersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'attempt_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],

            'question_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],

            'selected_option_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
            ],

            'is_correct' => [
                'type'    => 'BOOLEAN',
                'default' => false,
            ],

            'question_type_snapshot' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],

            'question_snapshot' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addKey('attempt_id');
        $this->forge->addKey('question_id');

        $this->forge->addForeignKey(
            'attempt_id',
            'assessment_attempts',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'question_id',
            'question_bank',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'selected_option_id',
            'question_options',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('assessment_answers');
    }

    public function down()
    {
        $this->forge->dropTable('assessment_answers');
    }
}