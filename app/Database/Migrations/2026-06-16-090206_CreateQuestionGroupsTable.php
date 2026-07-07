<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQuestionGroupsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'group_code' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],

            'group_type' => [
                'type' => 'ENUM',
                'constraint' => [
                    'standalone',
                    'reading',
                    'listening'
                ],
                'default' => 'standalone',
            ],

            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],

            'description' => [
                'type' => 'TEXT',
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
        $this->forge->addKey('group_code');

        $this->forge->createTable('question_groups');
    }

    public function down()
    {
        $this->forge->dropTable('question_groups');
    }
}