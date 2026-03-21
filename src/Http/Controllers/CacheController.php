<?php

namespace Morcen\Omni\Http\Controllers;

use Illuminate\View\View;

class CacheController
{
    public function index(): View
    {
        return view('omni::coming-soon', ['title' => 'Cache']);
    }
}
