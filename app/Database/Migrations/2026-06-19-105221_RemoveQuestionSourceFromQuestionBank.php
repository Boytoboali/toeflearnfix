<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveQuestionSourceFromQuestionBank extends Migration
{
    public function up()
    {
        $this->forge->dropColumn(
            'question_bank',
            'question_source'
        );
    }

    public function down()
    {
        $this->forge->addColumn(
            'question_bank',
            [
                'question_source' => [

                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,

                ]
            ]
        );
    }
}