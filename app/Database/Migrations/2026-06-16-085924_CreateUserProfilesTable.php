<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserProfilesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'user_id' => [
                'type'       => 'BIGINT',
                'unsigned'   => true,
            ],

            'avatar' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],

            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],

            'target_score' => [
                'type'       => 'INT',
                'default'    => 500,
            ],

            'current_level' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'Beginner',
            ],

            'bio' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            'xp' => [
                'type'    => 'INT',
                'default' => 0,
            ],

            'level' => [
                'type'    => 'INT',
                'default' => 1,
            ],

            'learning_streak' => [
                'type'    => 'INT',
                'default' => 0,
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
        $this->forge->addKey('user_id');

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('user_profiles');
    }

    public function down()
    {
        $this->forge->dropTable('user_profiles');
    }
}