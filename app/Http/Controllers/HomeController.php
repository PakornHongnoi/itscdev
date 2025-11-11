<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\RedirectResponse;

class HomeController extends Controller
{
    public function index(){
        // return view('home.index');
        if(!view::exists('home.index')){
            dump('view does not exists');
        }
        return view::first(['home.index' , 'index']);
        // return view('home.index');
    }

    public function test(){
        return view('test');
    }

    public function testSubmit(Request $request) {
        // request()->validate([
        //     'email' => 'required|email'
        // ]);

        $validated = $request->validate([
            'title' => 'required|unique:posts|max:255',
            'body' => 'required',
            'firstname' => 'required',
            'email' => 'required|email'
        ]);

        return 'ผ่านการตรวจสอบเรียบร้อยแล้ว';
        // $input = $request->all();
        // return $input;
    }

    public function changeLang($lang)
    {
        session(['locale' => $lang]);
        // app()->setLocale($lang);
        return back();
    }

}
