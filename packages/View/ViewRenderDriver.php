<?php

namespace Matusalem\Packages\View;

use Matusalem\Packages\Support\Path;

interface ViewRenderDriver
{
    /**
     * @param array<mixed,mixed> $bindings
     * @param array<string> $extensions
     */
    public function render(string $viewRoot, Path $viewPath, array $bindings, array $extensions): string;
}

