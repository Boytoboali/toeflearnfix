<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'System Administrator',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Student',
                'slug' => 'student',
                'description' => 'TOEFL Student',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('roles')->insertBatch($data);
    }
}