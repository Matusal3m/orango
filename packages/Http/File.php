<?php

namespace Matusalem\Packages\Http;

use Matusalem\Packages\Http\Contracts\File as FileContract;

class File implements FileContract
{
    public function __construct(
        protected readonly string $name,
        protected readonly string $type,
        protected readonly string $tmp_name,
        protected readonly int $error,
        protected readonly int $size,
    ) {}

    public function name(): string
    {
        return $this->name;
    }

    public function type(): string
    {
        return $this->type;
    }

    public function tmp_name(): string
    {
        return $this->tmp_name;
    }

    public function error(): int
    {
        return $this->error;
    }

    public function size(): int
    {
        return $this->size;
    }
}

