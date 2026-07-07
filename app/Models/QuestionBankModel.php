<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionBankModel extends Model
{
    protected $table = 'question_bank';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [

        'group_id',

        'material_id',

        'passage_id',

        'listening_set_id',

        'question_text',

        'explanation',

        'is_active',

    ];
}