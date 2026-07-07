<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOnboardingCompletedToUserProfiles extends Migration
{
    public function up()
    {
        $this->forge->addColumn('user_profiles', [
            'onboarding_completed' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('user_profiles', 'onboarding_completed');
    }
}
