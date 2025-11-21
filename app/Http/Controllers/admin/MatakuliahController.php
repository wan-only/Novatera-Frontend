<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function viewMataKuliah()
    {
        $matakuliah = [
            [
                'kode' => 'IF123',
                'mata kuliah' => 'data mining',
                'sks' => '4',
            ],
            [
                'kode' => 'IF321',
                'mata kuliah' => 'spk',
                'sks' => '2',
            ]
           
        ];
        return view('pages.MataKuliah', ['matakuliah' => $matakuliah]);
    }
}
