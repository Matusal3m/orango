<?php

use Matusalem\Packages\Container\Container;

$singletons = require_once __DIR__ . '/./singletons.php';

foreach ($singletons as $key => $concrete) {
    Container::singleton($key, $concrete);
}

