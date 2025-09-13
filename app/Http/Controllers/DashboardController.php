<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $namaAdmin = 'Gheral ganteng';
        $jumlahSiswa = 150;
        $jumlahGuru = 15;

        return view('dashboard', compact('namaAdmin', 'jumlahSiswa', 'jumlahGuru'));
    }
}
