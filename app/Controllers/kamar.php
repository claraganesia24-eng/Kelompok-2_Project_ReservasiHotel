<?php

namespace App\Controllers;

class Kamar extends BaseController
{
    public function index()
    {
        return view('pages/kamar', [
            'title' => 'Data Kamar'
        ]);
    }
}
