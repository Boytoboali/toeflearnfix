<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLearningMaterialExamplesTable extends Migration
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

            'example_text' => [
                'type' => 'LONGTEXT',
            ],

            'sort_order' => [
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

        $this->forge->createTable('learning_material_examples');
    }

    public function down()
    {
        $this->forge->dropTable('learning_material_examples');
    }
}