<?php

namespace App\Models;

use CodeIgniter\Model;

class UserAchievementModel extends Model
{
    protected $table = 'user_achievements';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $useTimestamps = true;

    protected $allowedFields = [
        'user_id',
        'achievement_id',
        'unlocked_at',
    ];
}