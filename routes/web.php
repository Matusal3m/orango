<?php

use Matusalem\Orango\Controllers\HomeController;
use Matusalem\Packages\Http\Router\Router;

Router::get('/', [HomeController::class, 'sendHi']);

