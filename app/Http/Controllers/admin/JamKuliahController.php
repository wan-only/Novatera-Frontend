<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JamKuliahController extends Controller
{
    public function viewJamKuliah()
    {
        $jamkuliah = [
            [
                'hari' => 'Senin',
                'mulai' => '17:00',
                'selesai' => '18:00',
                'kelas' => 'A',
                'ruang' => '3.1 Gedung Sastra'
            ],
            [
                'hari' => 'Selasa',
                'mulai' => '17:00',
                'selesai' => '18:00',
                'kelas' => 'B',
                'ruang' => '3.1 Gedung Sastra'
            ]
        ];
        return view('pages.JamKuliah', ['jamKuliah' => $jamkuliah]);
    }
}
