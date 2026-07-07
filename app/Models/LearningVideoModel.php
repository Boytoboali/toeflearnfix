<?php

namespace App\Models;

use CodeIgniter\Model;

class LearningVideoModel extends Model
{
    protected $table = 'learning_videos';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'material_id',
        'title',
        'video_type',
        'video_url',
        'duration_seconds',
    ];
}