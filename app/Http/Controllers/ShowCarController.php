<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShowCarController extends Controller
{
    public function __invoke(Request $request){
        return "__invokable";
    }
}
