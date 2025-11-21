<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function viewSemester()
    {
        $semester = [
            [
                'semester' => '1',

            ],
            [
                'semester' => '2',

            ],
            [
                'semester' => '3',

            ],
            [
                'semester' => '4',

            ],
            [
                'semester' => '5',

            ],
           
        ];
        return view('pages.Semester', ['semester' => $semester]);
}
}
