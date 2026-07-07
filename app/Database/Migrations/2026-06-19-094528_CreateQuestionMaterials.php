<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQuestionMaterials extends Migration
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

            'description' => [

                'type' => 'TEXT',
                'null' => true,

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

        $this->forge->addKey('group_id');

        $this->forge->createTable(
            'question_materials'
        );
    }

    public function down()
    {
        $this->forge->dropTable(
            'question_materials'
        );
    }
}