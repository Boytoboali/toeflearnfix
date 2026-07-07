<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQuestionCategories extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [

                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,

            ],

            'title' => [

                'type' => 'VARCHAR',
                'constraint' => 100,

            ],

            'slug' => [

                'type' => 'VARCHAR',
                'constraint' => 100,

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

        $this->forge->createTable(
            'question_categories'
        );
    }

    public function down()
    {
        $this->forge->dropTable(
            'question_categories'
        );
    }
}