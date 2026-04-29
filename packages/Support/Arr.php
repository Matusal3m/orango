<?php

namespace Matusalem\Packages\Support;

use InvalidArgumentException;

class Arr
{
    /**
     * @param array<int,mixed> $array
     */
    public static function get(array $array, string $key, mixed $default = null): mixed
    {
        if (!is_array($array)) {
            throw new InvalidArgumentException("Expected array on Arr::get, recived $array");
        }

        if (is_null($key)) {
            throw new InvalidArgumentException("Arr::get key cannot be null", 1);
        }

        if (isset($array[$key])) {
            return $array[$key];
        }

        foreach (explode('.', $key) as $segment) {
            if (is_array($array) && isset($array[$segment])) {
                $array = $array[$segment];
                continue;
            }

            return $default;
        }


        return $array;
    }
}
