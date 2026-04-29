<?php

use Matusalem\Packages\Core\Application;
use Matusalem\Packages\Core\Config;
use Matusalem\Packages\Support\FileSystem;

return [
    'app' => Application::create(web: __DIR__ . '/../routes/web.php'),
    'config' => new Config(configRoot: __DIR__ . '/../config'),
    'file_system' => new FileSystem()
];

