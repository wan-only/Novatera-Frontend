<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelasController extends Controller
{
      public function viewKelas()
    {
        $kelas = [
            [
                'kelas' => 'A',
            ],
            [
                'kelas' => 'B',
            ]
           
        ];
        return view('pages.Kelas', ['kelas' => $kelas]);
}
}