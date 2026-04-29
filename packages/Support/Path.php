<?php

namespace Matusalem\Packages\Support;

class Path
{
    public function __construct(protected readonly string $value) {}

    public static function fromDot(string $value): static
    {
        if (! static::isValidDotValue($value)) {
            throw new \InvalidArgumentException('A dot value cannot be empty or contain invalid chars');
        }

        if (! str_contains($value, '.')) {
            return new static($value);
        }

        $result = preg_replace('/\./', '/', $value);

        if (is_null($result)) {
            throw new \Exception('A error occured manipulating dot value to path value');
        }

        return new static($result);
    }

    private static function isValidDotValue(string $value): bool
    {
        $hasInvalidChars = preg_match('/[^a-zA-Z0-9.\-_]/', $value); // only accept letters, number and these special chars: . - _
        $isEmpty = empty($value);

        return !($hasInvalidChars || $isEmpty);
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function exists(): bool
    {
        return file_exists($this->value);
    }

    public function concat(string| Path $segment): static
    {
        return new static(rtrim($this->value, '/') . '/' . ltrim($segment, '/'));
    }

    public function normalized(): static
    {
        return new static($this->normalize($this->value));
    }

    private function normalize(string $path): string
    {
        if ($path === '') {
            return '';
        }

        $path = $this->normalizeSeparators($path);
        $path = $this->removeDuplicateSlashes($path);

        return $this->resolveSegments($path);
    }

    private function normalizeSeparators(string $path): string
    {
        return str_replace('\\', '/', $path);
    }

    private function removeDuplicateSlashes(string $path): string
    {
        return preg_replace('#/+#', '/', $path);
    }

    private function resolveSegments(string $path): string
    {
        $isAbsolute = str_starts_with($path, '/');

        $segments = explode('/', $path);
        $resolved = [];

        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }

            if ($segment === '..') {
                if (!empty($resolved)) {
                    array_pop($resolved);
                }
                continue;
            }

            $resolved[] = $segment;
        }

        $normalized = implode('/', $resolved);

        if ($isAbsolute) {
            $normalized = '/' . $normalized;
        }

        return $normalized === '' ? ($isAbsolute ? '/' : '.') : $normalized;
    }
}

