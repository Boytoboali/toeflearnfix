<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUniqueMaterialToLearningVideos extends Migration
{
    public function up()
    {
        $this->db->query("
            ALTER TABLE learning_videos
            ADD UNIQUE KEY unique_material_video (material_id)
        ");
    }

    public function down()
    {
        $this->db->query("
            ALTER TABLE learning_videos
            DROP INDEX unique_material_video
        ");
    }
}