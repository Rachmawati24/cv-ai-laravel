<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function index() {
        // Logika ini dikembangkan dengan bantuan AI untuk pengiriman data ke view
        return view('welcome_mahasiswa', [
            'nama' => 'Rachmawati Sya\'adah', 
            'mata_kuliah' => 'Pemrograman Web Lanjut'
        ]);
    }
}