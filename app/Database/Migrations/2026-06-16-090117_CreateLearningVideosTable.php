<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLearningVideosTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'material_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],

            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],

            'video_type' => [
                'type' => 'ENUM',
                'constraint' => ['youtube', 'upload'],
                'default' => 'youtube',
            ],

            'video_url' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],

            'duration_seconds' => [
                'type' => 'INT',
                'default' => 0,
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

        $this->forge->addKey('material_id');

        $this->forge->addForeignKey(
            'material_id',
            'learning_materials',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('learning_videos');
    }

    public function down()
    {
        $this->forge->dropTable('learning_videos');
    }
}