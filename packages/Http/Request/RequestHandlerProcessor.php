<?php

namespace Matusalem\Packages\Http\Request;

use Matusalem\Packages\Http\Contracts\RequestHandler;
use InvalidArgumentException;

class RequestHandlerProcessor implements RequestHandler
{
    private readonly RequestHandler $handler;

    public function __construct(mixed $handler)
    {
        $this->handler = $this->matchHandler($handler);
    }

    private function matchHandler(mixed $handler): RequestHandler
    {
        if (is_array($handler)) {
            return new InstanciableRequestHandler($handler[0], $handler[1]);
        }

        if (is_callable($handler)) {
            return new CallableRequestHandler($handler);
        }

        if (is_string($handler) || is_bool($handler) || is_int($handler) || is_float($handler)) {
            return new PrimitiveTypeRequestHandler($handler);
        }

        throw new InvalidArgumentException('The argument provided to the route is not a valid RequestHandler');
    }

    public function use(Request $request): void
    {
        $this->handler->use($request);
    }
}
