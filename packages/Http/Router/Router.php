<?php

namespace Matusalem\Packages\Http\Router;

use Matusalem\Packages\Http\Request\RequestHandlerProcessor;
use Matusalem\Packages\Http\Request\HttpMethod;
use Matusalem\Packages\Support\Collection;

class Router
{
    protected static Collection $routes;

    private static function register(HttpMethod $method, string $path, mixed $handler): Route
    {
        self::$routes ??= new Collection();

        $handler = new RequestHandlerProcessor($handler);

        $route = new Route($method, $path, $handler);

        self::$routes->add($route);

        return $route;
    }

    public static function get(string $path, mixed $handler): Route
    {
        return self::register(HttpMethod::GET, $path, $handler);
    }

    public static function post(string $path, mixed $handler): Route
    {
        return self::register(HttpMethod::POST, $path, $handler);
    }

    public static function patch(string $path, mixed $handler): Route
    {
        return self::register(HttpMethod::PATCH, $path, $handler);
    }

    public static function put(string $path, mixed $handler): Route
    {
        return self::register(HttpMethod::PUT, $path, $handler);
    }

    public static function delete(string $path, mixed $handler): Route
    {
        return self::register(HttpMethod::DELETE, $path, $handler);
    }

    /**
     * @return Collection<Route>
     */
    public static function routes(): Collection
    {
        return self::$routes;
    }
}
