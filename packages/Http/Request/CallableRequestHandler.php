<?php

namespace Matusalem\Packages\Http\Request;

use Matusalem\Packages\Container\Container;
use Matusalem\Packages\Http\Contracts\RequestHandler;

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
        $result = Container::resolveClosure($this->handler, $request->all());

        if ($result) echo $result;
    }
}

