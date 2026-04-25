<?php

namespace Matusalem\Packages\Http\Router;

use Matusalem\Packages\Http\Contracts\RequestHandler;
use Matusalem\Packages\Http\Request\HttpMethod;

class Route
{
    protected ?string $name;

    private const DINAMIC_ROUTE_REGEX = '/\{[^}]+\}/';

    public function __construct(
        public HttpMethod $method,
        protected string $_path,
        public RequestHandler $handler,
    ) {}

    public function name(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isStatic(): bool
    {
        return !preg_match(self::DINAMIC_ROUTE_REGEX, $this->path());
    }

    public function path(): string
    {
        return trim($this->_path, '/');
    }
}

