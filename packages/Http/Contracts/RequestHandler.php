<?php

namespace Matusalem\Packages\Http\Contracts;

use Matusalem\Packages\Http\Request\Request;

interface RequestHandler
{
    public function use(Request $request): void;
}
