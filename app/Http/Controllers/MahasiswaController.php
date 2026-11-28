<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = ['Dimas Nouval Aziz', 'Dihmad Nopal Ajiez', 'DNA'];

        return view('pages.mahasiswa', compact('mahasiswa'));
    }
}
