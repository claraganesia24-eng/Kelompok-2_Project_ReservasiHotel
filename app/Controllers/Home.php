<?php

namespace App\Controllers;

use App\Models\KamarModel;
use App\Models\ReservasiModel;
use App\Models\TamuModel;

class Home extends BaseController
{
    public function index()
    {
        $kamarModel     = new KamarModel();
        $reservasiModel = new ReservasiModel();
        $tamuModel      = new TamuModel();

        return view('pages/dashboard', [
            'title'         => 'Dashboard',
            'totalKamar'    => $kamarModel->countAllResults(),
            'totalReservasi'=> $reservasiModel->countAllResults(),
            'totalTamu'     => $tamuModel->countAllResults(),
            'kamarTersedia' => $kamarModel->where('status', 'Tersedia')->countAllResults(),
        ]);
    }
}
