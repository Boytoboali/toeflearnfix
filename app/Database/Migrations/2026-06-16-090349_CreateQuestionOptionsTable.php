<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQuestionOptionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'question_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],

            'option_label' => [
                'type' => 'CHAR',
                'constraint' => 1,
            ],

            'option_text' => [
                'type' => 'LONGTEXT',
            ],

            'is_correct' => [
                'type' => 'BOOLEAN',
                'default' => false,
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

        $this->forge->addKey('question_id');

        $this->forge->addForeignKey(
            'question_id',
            'question_bank',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('question_options');
    }

    public function down()
    {
        $this->forge->dropTable('question_options');
    }
}