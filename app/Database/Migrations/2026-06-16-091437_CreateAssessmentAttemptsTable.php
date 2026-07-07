<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAssessmentAttemptsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'user_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],

            'assessment_type' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'mini_quiz',
                    'practice_material',
                    'practice_type',
                    'simulation'
                ],
            ],

            // ❗ FIX: module_id DIHAPUS (tidak dipakai lagi)

            'material_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
            ],

            'total_questions' => [
                'type'    => 'INT',
                'default' => 0,
            ],

            'correct_answers' => [
                'type'    => 'INT',
                'default' => 0,
            ],

            'listening_score' => [
                'type'    => 'INT',
                'default' => 0,
            ],

            'structure_score' => [
                'type'    => 'INT',
                'default' => 0,
            ],

            'reading_score' => [
                'type'    => 'INT',
                'default' => 0,
            ],

            'total_score' => [
                'type'    => 'INT',
                'default' => 0,
            ],

            'started_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'finished_at' => [
                'type' => 'DATETIME',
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

        $this->forge->addKey('user_id');
        $this->forge->addKey('assessment_type');
        $this->forge->addKey('material_id');

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'material_id',
            'learning_materials',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('assessment_attempts');
    }

    public function down()
    {
        $this->forge->dropTable('assessment_attempts');
    }
}