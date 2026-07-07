<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserAchievementsTable extends Migration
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

            'achievement_id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
            ],

            'unlocked_at' => [
                'type' => 'DATETIME',
                'null' => true,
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
        $this->forge->addKey('achievement_id');

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'achievement_id',
            'achievements',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('user_achievements');
    }

    public function down()
    {
        $this->forge->dropTable('user_achievements');
    }
}