<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IPSettingsController extends Controller
{
    public function viewIPSemesterSettings()
    {
        $ipsetting = [
            [
                'from sign' => '>=',
                'to sign' => '<=',
                'min value' => '3',
                'max value' => '3.2',
                'max sks' => '21',

            ],
            [
                'from sign' => '<=',
                'to sign' => '>=',
                'min value' => '3.2',
                'max value' => '3.4',
                'max sks' => '22',

            ],

        ];
        return view('pages.IPSemesterSettings', ['ipsetting' => $ipsetting]);
    }
}
