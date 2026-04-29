<?php

use Matusalem\Packages\View\DefaultViewRenderDriver;

return [
    'driver' => DefaultViewRenderDriver::class,
    'root' => 'client/views',
    'extensions' => ['.html', '.php']
];

