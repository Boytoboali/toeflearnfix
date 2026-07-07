<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterReadingPassagesAddMaterial extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reading_passages', [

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
            'reading_passages',
            'material_id'
        );
    }
}