<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLearningMaterialsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'module_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],

            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],

            'slug' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'unique' => true,
            ],

            'description' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],

            'estimated_minutes' => [
                'type' => 'INT',
                'default' => 0,
            ],

            'sort_order' => [
                'type' => 'INT',
                'default' => 0,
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
        $this->forge->addKey('module_id');

        $this->forge->addForeignKey(
            'module_id',
            'learning_modules',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('learning_materials');
    }

    public function down()
    {
        $this->forge->dropTable('learning_materials');
    }
}