<?php

use Matusalem\Packages\Http\Request\Request;

require __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../bootstrap/bootstrap.php';

app()->handleRequest(Request::capture());
