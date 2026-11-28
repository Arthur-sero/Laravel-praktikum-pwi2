<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Dimas Nouval Aziz';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}

