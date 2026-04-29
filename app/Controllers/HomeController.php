<?php

namespace Matusalem\Orango\Controllers;

use Matusalem\Packages\View\View;

class HomeController
{
    public function sendHi(): View
    {
        return view('index');
    }
}
