<?php

namespace App\Models;

use CodeIgniter\Model;

class LearningMaterialExampleModel extends Model
{
    protected $table = 'learning_material_examples';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [

        'material_id',

        'section',

        'correct_text',

        'incorrect_text',

        'explanation',

        'sort_order',

    ];
}