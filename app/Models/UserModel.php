<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'role_id',
        'full_name',
        'email',
        'password',
        'status',
        'is_onboarded',
        'last_login',
        'email_verified_at',
    ];

    protected $useTimestamps = true;

    public function findByEmail(string $email)
    {
        return $this
            ->select('users.*, roles.slug as role_slug')
            ->join('roles', 'roles.id = users.role_id')
            ->where('email', $email)
            ->first();
    }
}