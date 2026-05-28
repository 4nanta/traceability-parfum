<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ],
            [
                'username' => 'supplier1',
                'password' => password_hash('supplier123', PASSWORD_DEFAULT),
                'role'     => 'supplier',
            ],
            [
                'username' => 'pabrik1',
                'password' => password_hash('pabrik123', PASSWORD_DEFAULT),
                'role'     => 'pengolah',
            ],
            [
                'username' => 'distro1',
                'password' => password_hash('distro123', PASSWORD_DEFAULT),
                'role'     => 'distributor',
            ],
        ];

        // Eksekusi insert data ke tabel users
        $this->db->table('users')->insertBatch($data);
    }
}