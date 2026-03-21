<?php

namespace Morcen\Omni\Http\Controllers;

use Illuminate\View\View;

class LogsController
{
    public function index(): View
    {
        return view('omni::coming-soon', ['title' => 'Logs']);
    }
}
