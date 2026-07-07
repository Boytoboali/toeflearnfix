<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionCategoryModel extends Model
{
    protected $table = 'question_categories';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [

        'title',

        'slug',

        'sort_order',

        'is_active',

    ];
}