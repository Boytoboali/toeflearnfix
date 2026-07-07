<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserMaterialProgressTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'user_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],

            'material_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],

            'video_completed' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],

            'material_completed' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],

            'quiz_completed' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],

            'completion_percentage' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'default' => 0,
            ],

            'completed_at' => [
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
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('user_material_progress');
    }

    public function down()
    {
        $this->forge->dropTable('user_material_progress');
    }
}