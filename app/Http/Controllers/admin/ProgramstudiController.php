<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProgramstudiController extends Controller
{
      public function viewProgramStudi()
    {
        $programstudi = [
            [
                'jurusan' => 'informatika',
            ],
            [
                'jurusan' => 'elektro',
            ]
           
        ];
        return view('pages.ProgramStudi', ['programstudi' => $programstudi]);
}
}
