<?php

use Matusalem\Packages\Container\Container;
use Matusalem\Packages\View\View;

if (! function_exists('app')) {
    /**
     * @return Matusalem\Packages\Core\Application
     */
    function app()
    {
        return Container::resolve('app');
    }
}

if (! function_exists('config')) {

    function config()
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

