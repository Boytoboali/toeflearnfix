<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterQuestionGroupsAddCategory extends Migration
{
    public function up()
    {
        $this->forge->addColumn(
            'question_groups',
            [

                'category_id' => [

                    'type' => 'BIGINT',
                    'unsigned' => true,
                    'null' => true,

                ]

            ]
        );
    }

    public function down()
    {
        $this->forge->dropColumn(
            'question_groups',
            'category_id'
        );
    }
}