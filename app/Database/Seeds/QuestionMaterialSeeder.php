<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionMaterialModel extends Model
{
    protected $table = 'question_materials';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [

        'group_id',

        'title',

        'description',

        'sort_order',

        'is_active',

    ];
}