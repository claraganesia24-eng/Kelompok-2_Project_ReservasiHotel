<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $ada = $this->db->table('users')
            ->where('username', 'admin')
            ->countAllResults();

        if ($ada > 0) {
            echo "Akun Admin sudah tersedia.";
            return;
        }

        $this->db->table('users')->insert([
            'nama'       => 'Administrator',
            'username'   => 'admin',
            'password'   => password_hash(
                'GantiPasswordIni123!',
                PASSWORD_DEFAULT
            ),
            'role'       => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        echo "Akun Admin berhasil dibuat.";
    }
}