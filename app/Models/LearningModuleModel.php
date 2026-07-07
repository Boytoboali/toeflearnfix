<?php

namespace App\Models;

use CodeIgniter\Model;

class LearningModuleModel extends Model
{
    protected $table = 'learning_modules';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'title',
        'slug',
        'description',
        'is_active',
    ];
}