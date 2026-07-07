<?php

namespace App\Models;

use CodeIgniter\Model;

class AssessmentAnswerModel extends Model
{
    protected $table = 'assessment_answers';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'attempt_id',
        'question_id',
        'selected_option_id',
        'is_correct',
        'question_type_snapshot',
        'question_snapshot',
    ];
}