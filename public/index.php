<?php

use Matusalem\MyPlace\Controllers\HomeController;

require __DIR__ . '/../vendor/autoload.php';

$controller = new HomeController();

echo $controller->sendHi();
