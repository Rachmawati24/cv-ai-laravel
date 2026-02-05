<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa; // Pastikan ini ada

class MahasiswaController extends Controller
{
    // Fungsi untuk menampilkan tabel
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    // Fungsi untuk menampilkan formulir tambah data
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Fungsi untuk menyimpan data (Logika Validasi DIMASUKKAN DI SINI)
    public function store(Request $request)
    {
        // 1. Validasi dulu inputannya
        $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'kelas' => 'required',
            'matakuliah' => 'required',
        ]);

        // 2. Kalau valid, simpan ke database
        Mahasiswa::create($request->all());

        // 3. Balik ke halaman utama
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil disimpan!');
    }
}