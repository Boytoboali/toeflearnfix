<?php

namespace App\Models;

use CodeIgniter\Model;

class UserMaterialProgressModel extends Model
{
    protected $table = 'user_material_progress';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'user_id',
        'material_id',
        'video_completed',
        'explanation_completed',
        'material_completed',
        'quiz_completed',
        'completion_percentage',
        'completed_at',
    ];
}