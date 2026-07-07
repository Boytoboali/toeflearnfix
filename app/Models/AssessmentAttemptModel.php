<?php

namespace App\Models;

use CodeIgniter\Model;

class AssessmentAttemptModel extends Model
{
    protected $table =
        'assessment_attempts';

    protected $primaryKey =
        'id';

    protected $allowedFields = [
        'user_id',
        'assessment_type',
        'material_id',
        'total_questions',
        'correct_answers',
        'listening_score',
        'structure_score',
        'reading_score',
        'total_score',
        'flagged_count',
        'started_at',
        'finished_at'
    ];

    protected $useTimestamps = true;
}