<?php

namespace Matusalem\Packages\Http\Contracts;

interface File
{
    public function name(): string;
    public function type(): string;
    public function tmp_name(): string;
    public function error(): int;
    public function size(): int;
}
