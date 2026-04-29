<?php

namespace Matusalem\Packages\View;

use Matusalem\Packages\Support\Path;
use Matusalem\Packages\View\ViewRenderDriver;

class DefaultViewRenderDriver implements ViewRenderDriver
{
    public function render(string $viewRoot, Path $viewPath, array $bindings, array $extensions): string
    {
        $path = $viewRoot . '/' . $viewPath;

        foreach ($extensions as $ext) {
            if (file_exists("$path$ext")) {
                return file_get_contents("$path$ext");
            }
        }

        throw new \Exception("The template was not found", 1);
    }
}

