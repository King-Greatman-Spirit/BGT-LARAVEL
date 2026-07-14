<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public string $bannerImage;

    public function __construct(?string $bannerImage = null)
    {
        $this->bannerImage = $bannerImage ?? asset('images/banner/seven.jpg');
    }
    
    public function render(): View
    {
        return view('layouts.guest');
    }
}
