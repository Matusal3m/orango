<?php

namespace Matusalem\Packages\Core;

use Matusalem\Packages\Http\Request\Request;
use Matusalem\Packages\Http\Router\Route;
use Matusalem\Packages\Http\Router\Router;

class Application
{
    private function __construct()
    {
    }

    public static function create(string $web): static
    {
        require_once $web;

        return new static();
    }

    public function handleRequest(Request $request): void
    {
        $routes = Router::routes();

        $path = $request->path();

        $routes = $routes->filter(
            fn($route) => $request->isMethod($route->method)
        );

        foreach ($routes->all() as $route) {
            if ($route->isStatic() && $route->path() === $path) {
                $this->dispatch($route, $request);
                return;
            }

            if (! $route->isStatic()) {
                $pattern = $this->convertToRegex($route->path());

                if (! preg_match($pattern, $path, $matches)) continue;

                $params = $this->extractParams($route->path(), $matches);

                $request->setParams($params);

                $this->dispatch($route, $request);
                return;
            }
        }

        http_response_code(404);
    }

    private function dispatch(Route $route, Request $request): void
    {
        $handler = $route->handler;

        $handler->use($request);
    }

    private function convertToRegex(string $path): string
    {
        // /users/{id} → #^/users/([^/]+)$#
        $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    /**
     * @param array<int,mixed> $matches
     * @return array<mixed,mixed>
     */
    private function extractParams(string $path, array $matches): array
    {
        preg_match_all('/\{([^}]+)\}/', $path, $keys);

        $params = [];

        foreach ($keys[1] as $index => $key) {
            $params[$key] = $matches[$index + 1];
        }

        return $params;
    }
}

