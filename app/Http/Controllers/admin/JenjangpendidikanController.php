<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JenjangpendidikanController extends Controller
{
     public function viewJenjangPendidikan()
    {
        $jenjangpendidikan = [
            [
                'jenjang pendidikan' => 'S1',
            ],
            [
                'jenjang pendidikan' => 'D2',
            ]
           
        ];
        return view('pages.JenjangPendidikan', ['jenjangpendidikan' => $jenjangpendidikan]);
}

}