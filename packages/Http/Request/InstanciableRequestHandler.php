<?php

namespace Matusalem\Packages\Http\Request;

use Closure;
use Matusalem\Packages\Container\Container;

class InstanciableRequestHandler extends CallableRequestHandler
{
    public function __construct(
        private string $class,
        private string $method
    ) {
        $instance = Container::resolve($this->class);

        $closure = Closure::fromCallable([$instance, $this->method]);

        parent::__construct($closure);
    }
}

