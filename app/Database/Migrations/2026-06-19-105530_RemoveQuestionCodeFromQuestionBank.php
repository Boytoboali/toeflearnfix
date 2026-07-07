<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveQuestionCodeFromQuestionBank extends Migration
{
    public function up()
    {
        $this->forge->dropColumn(
            'question_bank',
            'question_code'
        );
    }

    public function down()
    {
        $this->forge->addColumn(
            'question_bank',
            [
                'question_code' => [

                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,

                ]
            ]
        );
    }
}