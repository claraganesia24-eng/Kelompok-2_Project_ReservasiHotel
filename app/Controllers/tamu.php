<?php

namespace App\Controllers;

class Tamu extends BaseController
{
    public function index()
    {
        return view('pages/tamu', [
            'title' => 'Data Tamu'
        ]);
    }
}
