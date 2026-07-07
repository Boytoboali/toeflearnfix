<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLearningMaterialContentsTable extends Migration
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

            // 1 explanation per material
            'explanation' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],

            // banyak contoh (disimpan JSON atau LONGTEXT)
            'examples' => [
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
        $this->forge->addKey('material_id');

        $this->forge->addForeignKey(
            'material_id',
            'learning_materials',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('learning_material_contents');
    }

    public function down()
    {
        $this->forge->dropTable('learning_material_contents');
    }
}