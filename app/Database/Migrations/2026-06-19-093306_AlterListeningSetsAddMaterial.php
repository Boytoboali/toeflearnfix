<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterListeningSetsAddMaterial extends Migration
{
    public function up()
    {
        $this->forge->addColumn('listening_sets', [

            'material_id' => [

                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'after' => 'id',

            ],

        ]);
    }

    public function down()
    {
        $this->forge->dropColumn(
            'listening_sets',
            'material_id'
        );
    }
}