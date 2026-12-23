<?php

namespace App\Controllers;

class Reservasi extends BaseController
{
    public function index()
    {
        return view('pages/reservasi', [
            'title' => 'Data Reservasi'
        ]);
    }
}
