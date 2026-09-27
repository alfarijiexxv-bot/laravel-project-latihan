<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nim' => '251011700456',
            'nama'=> 'salman',
            'jurusan' => 'Sistem Informasi',
            'kampus'=> 'Universitas Pamulang',
            'email' => 'salmanfauzie46@gmail.com',
            'status'=> 'aktif',
        ];
        return view('layout.page.mahasiswa', compact('mahasiswa'));
    }
}