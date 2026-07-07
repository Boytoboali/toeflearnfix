<?php

namespace App\Models;

use CodeIgniter\Model;

class LearningMaterialModel extends Model
{
    protected $table = 'learning_materials';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'module_id',
        'title',
        'slug',
        'description',
        'estimated_minutes',
        'sort_order',
        'is_active',

        'question_group_id',
        'question_material_id',
    ];
}