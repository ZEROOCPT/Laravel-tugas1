<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
{
    $siswa = [
        'nama'    => 'Made Narendra DHanadyata Nurjaya',
        'kelas'   => '11 PPLG 2',
        'sekolah' => 'SMK RADEN UMAR SAID KUDUS'
    ];

    return view('profil', [
        'title'   => 'Profile',
        'nama'    => $siswa['nama'],
        'kelas'   => $siswa['kelas'],
        'sekolah' => $siswa['sekolah'],
    ]);
}

}
