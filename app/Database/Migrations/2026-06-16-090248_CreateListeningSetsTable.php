<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateListeningSetsTable extends Migration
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
            ],

            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],

            'audio_file' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],

            'transcript' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],

            'duration_seconds' => [
                'type' => 'INT',
                'default' => 0,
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

        $this->forge->addForeignKey(
            'group_id',
            'question_groups',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('listening_sets');
    }

    public function down()
    {
        $this->forge->dropTable('listening_sets');
    }
}