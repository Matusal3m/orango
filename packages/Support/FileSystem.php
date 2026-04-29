<?php

namespace Matusalem\Packages\Support;

class FileSystem
{
    public function read(string|Path $path): string
    {
        return file_get_contents($path);
    }

    public function root(string|Path $path) : string
    {
        $root = new Path(app()->root());
        return $this->read($root->concat($path));
    }

}

