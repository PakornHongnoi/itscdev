<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SearchForm extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $action = '/search',
        public string $method = 'GET'
    )
    {
        
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.search-form');
        // return view('components.search-form');
    }

    public function test(){
        return 'searchForm test func';
    }

    public function test2(){
        return 'searchForm test2 func';
    }
}
