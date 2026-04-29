<?php

namespace Matusalem\Packages\View;

use Matusalem\Packages\Support\Path;

class View
{
    protected Path $path;

    public function __construct(
        string $path,
        protected ?array $bindings,
        protected ViewRenderDriver $driver
    ) {
        $this->path = Path::fromDot($path);
    }

    public function __toString(): string
    {
        $configRoot = app()->root() . '/' . config()->get('view.root');

        return $this->driver->render(
            $configRoot,
            $this->path,
            $this->bindings,
            config()->get('view.extensions')
        );
    }
}

