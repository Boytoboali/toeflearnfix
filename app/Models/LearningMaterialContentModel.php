<?php

namespace App\Models;

use CodeIgniter\Model;

class LearningMaterialContentModel extends Model
{
    protected $table = 'learning_material_contents';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'material_id',
        'explanation',
    ];
}