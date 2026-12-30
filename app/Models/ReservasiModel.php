<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservasiModel extends Model
{
    protected $table         = 'reservasi';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'kode_reservasi',
        'tamu_id',
        'kamar_id',
        'check_in',
        'check_out',
        'total_harga',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Fetch all reservations joined with guest and room details.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getWithDetails(): array
    {
        return $this->select('reservasi.*, tamu.nama AS nama_tamu, kamar.nomor_kamar, kamar.tipe_kamar, kamar.harga AS harga_kamar')
            ->join('tamu', 'tamu.id = reservasi.tamu_id')
            ->join('kamar', 'kamar.id = reservasi.kamar_id')
            ->orderBy('reservasi.id', 'DESC')
            ->findAll();
    }
}
