<?php

use Matusalem\MyPlace\Controllers\HomeController;
use Matusalem\Packages\Http\Router\Router;

Router::get('/', [HomeController::class, 'sendHi']);

