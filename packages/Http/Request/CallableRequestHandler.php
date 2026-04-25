<?php

namespace Matusalem\Packages\Http\Request;

use Matusalem\Packages\Container\Container;
use Matusalem\Packages\Http\Contracts\RequestHandler;
use ReflectionFunction;

class CallableRequestHandler implements RequestHandler
{
    private readonly mixed $handler;

    /**
     * @param callable(): mixed $handler
     */
    public function __construct(callable $handler)
    {
        $this->handler = $handler;
    }

    public function use(Request $request): void
    {
        $closureReturnType = new ReflectionFunction($this->handler)->getReturnType();

        if ($closureReturnType->__toString() === 'void') {
            Container::resolveClosure($this->handler, $request->all());
            return;
        }

        // the output needs to be treated.
        echo Container::resolveClosure($this->handler, $request->all());
    }
}

