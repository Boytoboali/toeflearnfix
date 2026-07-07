<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveQuestionTypeFromQuestionBank extends Migration
{
    public function up()
    {
        $this->forge->dropColumn(
            'question_bank',
            'question_type'
        );
    }

    public function down()
    {
        $this->forge->addColumn(
            'question_bank',
            [
                'question_type' => [

                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => true,

                ]
            ]
        );
    }
}