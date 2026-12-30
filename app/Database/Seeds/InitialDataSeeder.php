<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        $this->call('UsersSeeder');

        if ($this->db->table('kamar')->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $this->db->table('kamar')->insertBatch([
                [
                    'nomor_kamar' => '101',
                    'tipe_kamar'  => 'Standard',
                    'harga'       => 250000,
                    'kapasitas'   => 2,
                    'status'      => 'Tersedia',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'nomor_kamar' => '102',
                    'tipe_kamar'  => 'Deluxe',
                    'harga'       => 400000,
                    'kapasitas'   => 2,
                    'status'      => 'Tersedia',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'nomor_kamar' => '103',
                    'tipe_kamar'  => 'Suite',
                    'harga'       => 650000,
                    'kapasitas'   => 4,
                    'status'      => 'Perawatan',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'nomor_kamar' => '104',
                    'tipe_kamar'  => 'Deluxe',
                    'harga'       => 400000,
                    'kapasitas'   => 2,
                    'status'      => 'Tersedia',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ]);
        }

        if ($this->db->table('tamu')->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $this->db->table('tamu')->insertBatch([
                [
                    'nama'       => 'Andi Pratama',
                    'no_telepon' => '081234567890',
                    'email'      => 'andi@gmail.com',
                    'alamat'     => 'Samarinda',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama'       => 'Siti Rahma',
                    'no_telepon' => '082345678901',
                    'email'      => 'siti@gmail.com',
                    'alamat'     => 'Bontang',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama'       => 'Budi Santoso',
                    'no_telepon' => '085678901234',
                    'email'      => 'budi@gmail.com',
                    'alamat'     => 'Balikpapan',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        if ($this->db->table('reservasi')->countAllResults() === 0) {
            $tamu  = $this->db->table('tamu')->orderBy('id', 'ASC')->get()->getResultArray();
            $kamar = $this->db->table('kamar')->orderBy('id', 'ASC')->get()->getResultArray();

            if (count($tamu) >= 3 && count($kamar) >= 3) {
                $now = date('Y-m-d H:i:s');
                $this->db->table('reservasi')->insertBatch([
                    [
                        'kode_reservasi' => 'RSV-001',
                        'tamu_id'        => $tamu[0]['id'],
                        'kamar_id'       => $kamar[0]['id'],
                        'check_in'       => '2026-12-25',
                        'check_out'      => '2026-12-27',
                        'total_harga'    => 500000,
                        'status'         => 'Dikonfirmasi',
                        'created_at'     => $now,
                        'updated_at'     => $now,
                    ],
                    [
                        'kode_reservasi' => 'RSV-002',
                        'tamu_id'        => $tamu[1]['id'],
                        'kamar_id'       => $kamar[1]['id'],
                        'check_in'       => '2026-12-26',
                        'check_out'      => '2026-12-28',
                        'total_harga'    => 800000,
                        'status'         => 'Menunggu',
                        'created_at'     => $now,
                        'updated_at'     => $now,
                    ],
                    [
                        'kode_reservasi' => 'RSV-003',
                        'tamu_id'        => $tamu[2]['id'],
                        'kamar_id'       => $kamar[2]['id'],
                        'check_in'       => '2026-12-28',
                        'check_out'      => '2026-12-30',
                        'total_harga'    => 1300000,
                        'status'         => 'Selesai',
                        'created_at'     => $now,
                        'updated_at'     => $now,
                    ],
                ]);
            }
        }
    }
}
