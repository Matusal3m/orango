<?php

namespace Matusalem\Packages\Support;

class Html
{
    public static function escape(string $value): string
    {
        return htmlspecialchars(
            $value,
            ENT_QUOTES,
            "UTF-8",
        );
    }

    /**
     * @param array<int,mixed> $items
     */
    public static function implode(array $items, ?callable $callback = null): string
    {
        if (! $callback) {
            return implode(PHP_EOL, $items);
        }

        return implode(PHP_EOL, array_map($items, $callback));
    }
}
