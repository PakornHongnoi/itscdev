<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Home extends Component
{

    // public string $test;
    public function render(): View|Closure|string
    {
        return view('components.home');
    }

    public function test(){
        return 'test value from homefunc';
    }

    public function test2(){
        return 'searchForm test2 func';
    }
}