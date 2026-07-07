<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionGroupModel extends Model
{
    protected $table = 'question_groups';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [

        'category_id',

        'group_code',

        'group_type',

        'title',

        'description',

        'is_active',

    ];
}