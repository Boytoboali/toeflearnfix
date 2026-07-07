<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQuestionBankTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'group_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'null' => true,
            ],

            'material_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'null' => true,
            ],

            'question_code' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'question_source' => [
                'type' => 'ENUM',
                'constraint' => [
                    'mini_quiz',
                    'practice',
                    'simulation',
                    'all'
                ],
                'default' => 'all',
            ],

            'question_type' => [
                'type' => 'ENUM',
                'constraint' => [
                    'structure',
                    'written_expression',
                    'reading',
                    'listening'
                ],
            ],

            'question_text' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],

            'difficulty' => [
                'type' => 'ENUM',
                'constraint' => [
                    'easy',
                    'medium',
                    'hard'
                ],
                'default' => 'medium',
            ],

            'explanation' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],

            'is_active' => [
                'type' => 'BOOLEAN',
                'default' => true,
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

        $this->forge->addKey('group_id');
        $this->forge->addKey('material_id');

        $this->forge->addForeignKey(
            'group_id',
            'question_groups',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'material_id',
            'learning_materials',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('question_bank');
    }

    public function down()
    {
        $this->forge->dropTable('question_bank');
    }
}