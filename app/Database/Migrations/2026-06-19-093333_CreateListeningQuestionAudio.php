<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateListeningQuestionAudio extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [

                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,

            ],

            'question_id' => [

                'type' => 'INT',
                'constraint' => 11,

            ],

            'audio_file' => [

                'type' => 'VARCHAR',
                'constraint' => 255,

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
            'listening_question_audio'
        );
    }

    public function down()
    {
        $this->forge->dropTable(
            'listening_question_audio'
        );
    }
}