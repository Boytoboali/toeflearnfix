<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterQuestionBankAddRelations extends Migration
{
    public function up()
    {
        $this->forge->addColumn('question_bank', [

            'passage_id' => [

                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'after' => 'material_id',

            ],

            'listening_set_id' => [

                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'after' => 'passage_id',

            ],

        ]);
    }

    public function down()
    {
        $this->forge->dropColumn(
            'question_bank',
            'passage_id'
        );

        $this->forge->dropColumn(
            'question_bank',
            'listening_set_id'
        );
    }
}