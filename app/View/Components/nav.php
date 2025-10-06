<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Route;

class nav extends Component
{
    /**public $active;
     * Create a new component instance.
     */

  public $active;
    public function __construct()
    {
        $this->active = Route::currentRouteName();
        
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.nav');
    }
}
