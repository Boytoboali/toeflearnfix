<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGeneratedReportsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true,
            ],

            'user_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],

            'report_type' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],

            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addKey('user_id');

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('generated_reports');
    }

    public function down()
    {
        $this->forge->dropTable('generated_reports');
    }
}