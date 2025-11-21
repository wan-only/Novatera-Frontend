<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
      public function viewUser()
    {
        $user = [
            [
                'username' => 'NIM',
                'email' => 'awokawok@gmail.com',

            ],
            [
                'username' => 'NIP',
                'email' => 'qwert@gmail.com',

            ],
           
        ];
        return view('pages.User', ['user' => $user]);
}
}
