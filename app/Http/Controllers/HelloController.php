<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function welcome(){
        // return 'x';
        return view('hello.welcome',[
            'name' => 'john',
            'surname' => 'doe'
        ]);
    }
}
