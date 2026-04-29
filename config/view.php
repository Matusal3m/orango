<?php

use Matusalem\Packages\View\PlatesViewRenderDriver;

return [
    'driver' => PlatesViewRenderDriver::class,
    'root' => 'client/views',
    'extensions' => ['.html', '.php'],
    '404_page' => fs()->root('client/views/404_page.html'),
];

