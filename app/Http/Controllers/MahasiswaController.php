<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nim' => '251011701261',
            'nama' => 'muhamad alfaridzi',
            'jurusan' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email' => 'alfaridzi1246@gmail.com',
            'status' => 'aktif',
        ];

        return view('page.profile', compact('mahasiswa'));
    }
}