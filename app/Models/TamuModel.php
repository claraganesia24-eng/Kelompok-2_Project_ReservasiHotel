<?php

namespace App\Models;

use CodeIgniter\Model;

class TamuModel extends Model
{
    protected $table         = 'tamu';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'nama',
        'no_telepon',
        'email',
        'alamat',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
