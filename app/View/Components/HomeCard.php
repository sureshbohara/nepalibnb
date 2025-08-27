<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class HomeCard extends Component
{
    public $listing;
    public $altText;

    public function __construct($listing, $altText = ''){
        $this->listing = $listing;
        $this->altText = $altText;
    }

    public function render(): View|Closure|string
    {
        return view('components.home-card');
    }
}
