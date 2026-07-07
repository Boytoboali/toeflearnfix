<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $adminRole = $this->db
            ->table('roles')
            ->where('slug', 'admin')
            ->get()
            ->getRow();

        if (!$adminRole) {
            return;
        }

        $this->db->table('users')->insert([
            'role_id' => $adminRole->id,
            'full_name' => 'Super Admin',
            'email' => 'admin@toeflearn.com',
            'password' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'status' => 'active',
            'is_onboarded' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $userId = $this->db->insertID();

        $this->db->table('user_profiles')->insert([
            'user_id' => $userId,
            'target_score' => 600,
            'current_level' => 'Admin',
            'xp' => 0,
            'level' => 1,
            'learning_streak' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}