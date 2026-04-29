<?php

namespace Matusalem\Packages\View;

use Matusalem\Packages\Container\Container;
use Matusalem\Packages\Support\Path;
use League\Plates\Engine;

class PlatesViewRenderDriver implements ViewRenderDriver
{
    public function render(string $viewRoot, Path $viewPath, array $bindings, array $extensions): string
    {
        $templates = $this->getEngine($viewRoot, $extensions);

        $filename = $this->getExistingFilename($viewRoot, $viewPath, $extensions);

        if (! $filename) {
            throw new \Exception("The template was not found", 1);
        }

        return $templates->render($filename, $bindings);
    }

    /**
     * @param array<string> $extensions
     */
    private function getEngine(string $viewRoot): Engine
    {
        return Container::resolveAndRegister(
            'plates_template',
            fn() => new Engine($viewRoot)->setFileExtension(null)
        );
    }

    /**
     * @param array<int,mixed> $extensions
     */
    private function getExistingFilename(string $viewRoot, string $viewPath, array $extensions): string|null
    {
        $path = "$viewRoot/$viewPath";

        foreach ($extensions as $ext) {
            if (file_exists("$path$ext")) return "$viewPath$ext";
        }

        return null;
    }
}

