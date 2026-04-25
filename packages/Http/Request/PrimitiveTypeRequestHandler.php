<?php

namespace Matusalem\Packages\Http\Request;

use Matusalem\Packages\Http\Contracts\RequestHandler;

class PrimitiveTypeRequestHandler implements RequestHandler
{
    public function __construct(
        private readonly string|bool|int|float $value
    ) {}

    public function use(Request $request): void
    {
        echo "$this->value";
    }
}
