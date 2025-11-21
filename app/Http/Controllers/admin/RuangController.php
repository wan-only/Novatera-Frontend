<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function viewRuang()
    {
        $ruang = [
            [
                'ruang' => '3.3.3',

            ],
            [
                'ruang' => 'amphi',

            ],

        ];
        return view('pages.Ruang', ['ruang' => $ruang]);
    }
}
