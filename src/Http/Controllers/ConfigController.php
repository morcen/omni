<?php

namespace Morcen\Omni\Http\Controllers;

use Illuminate\View\View;

class ConfigController
{
    public function index(): View
    {
        return view('omni::coming-soon', ['title' => 'Config']);
    }
}
