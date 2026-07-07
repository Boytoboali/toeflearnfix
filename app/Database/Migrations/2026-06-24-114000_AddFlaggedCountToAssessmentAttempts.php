<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFlaggedCountToAssessmentAttempts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('assessment_attempts', [
            'flagged_count' => [
                'type' => 'INT',
                'default' => 0,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('assessment_attempts', 'flagged_count');
    }
}
