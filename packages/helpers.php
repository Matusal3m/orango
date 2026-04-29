<?php

use Matusalem\Packages\Container\Container;
use Matusalem\Packages\Core\Application;
use Matusalem\Packages\Core\Config;
use Matusalem\Packages\Support\FileSystem;
use Matusalem\Packages\View\View;

if (! function_exists('app')) {

    function app(): Application
    {
        return Container::resolve('app');
    }
}

if (! function_exists('config')) {


    function config(): Config
    {
        return Container::resolve('config');
    }
}

if (! function_exists('view')) {

    function view(string $path, ?array $bindings = []): View
    {
        $driver = Container::resolve(config()->get('view.driver'));
        return new View($path, $bindings, $driver);
    }
}


if (! function_exists('dd')) {

    function dd($value)
    {
        var_dump($value);
        die();
    }
}

if (! function_exists('fs')) {

    function fs(): FileSystem
    {
        return Container::resolve('file_system');
    }
}
