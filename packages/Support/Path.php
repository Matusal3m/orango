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
}

