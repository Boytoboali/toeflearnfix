<?php

namespace App\Models;

use CodeIgniter\Model;

class UserProfileModel extends Model
{
    protected $table = 'user_profiles';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'avatar',
        'phone',
        'target_score',
        'current_level',
        'bio',
        'xp',
        'level',
        'learning_streak',
        'onboarding_completed',
    ];

    protected $useTimestamps = true;
}