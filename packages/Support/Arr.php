<?php

namespace Matusalem\Packages\Support;

class Arr
{
    /**
     * Get an item from an array using "dot" notation.
     *
     * code from: https://github.com/laravel/framework/blob/13.x/src/Illuminate/Collections/Arr.php#L481
     *
     * @param  \ArrayAccess|array  $array
     * @param  string|int|null  $key
     * @param  mixed  $default
     * @return mixed
     */
    public static function get($array, $key, $default = null)
    {
        $value = function ($value, ...$args) {
            return $value instanceof \Closure ? $value(...$args) : $value;
        };

        if (! static::accessible($array)) {
            return $value($default);
        }

        if (is_null($key)) {
            return $array;
        }

        if (static::exists($array, $key)) {
            return $array[$key];
        }

        if (! str_contains($key, '.')) {
            return $value($default);
        }

        foreach (explode('.', $key) as $segment) {
            if (static::accessible($array) && static::exists($array, $segment)) {
                $array = $array[$segment];
            } else {
                return $value($default);
            }
        }

        return $array;
    }

    /**
     * Flatten a multi-dimensional associative array with dots.
     *
     * code from: https://github.com/laravel/framework/blob/13.x/src/Illuminate/Collections/Arr.php#L185
     *
     * @param  iterable  $array
     * @param  string  $prepend
     * @param  int  $depth
     * @return array
     */
    public static function dot($array, $prepend = '', $depth = INF)
    {
        $results = [];

        $flatten = function ($data, $prefix, $currentDepth) use (&$results, &$flatten, $depth): void {
            foreach ($data as $key => $value) {
                $newKey = $prefix.$key;

                if (is_array($value) && ! empty($value) && $currentDepth < $depth) {
                    $flatten($value, $newKey.'.', $currentDepth + 1);
                } else {
                    $results[$newKey] = $value;
                }
            }
        };

        $flatten($array, $prepend, 0);

        // Destroy self-referencing closure to avoid memory leak...
        $flatten = null;

        return $results;
    }

    /**
     * Convert a flatten "dot" notation array into an expanded array.
     *
     * code from: https://github.com/laravel/framework/blob/13.x/src/Illuminate/Collections/Arr.php#L215
     * @param  iterable  $array
     * @return array
     */
    public static function undot($array)
    {
        $results = [];

        foreach ($array as $key => $value) {
            static::set($results, $key, $value);
        }

        return $results;
    }

    /**
     * Set an array item to a given value using "dot" notation.
     *
     * If no key is given to the method, the entire array will be replaced.
     *
     * code from: https://github.com/laravel/framework/blob/13.x/src/Illuminate/Collections/Arr.php#L1002
     *
     * @param  array  $array
     * @param  string|int|null  $key
     * @param  mixed  $value
     * @return array
     */
    public static function set(&$array, $key, $value)
    {
        if (is_null($key)) {
            return $array = $value;
        }

        $keys = explode('.', $key);

        foreach ($keys as $i => $key) {
            if (count($keys) === 1) {
                break;
            }

            unset($keys[$i]);

            // If the key doesn't exist at this depth, we will just create an empty array
            // to hold the next value, allowing us to create the arrays to hold final
            // values at the correct depth. Then we'll keep digging into the array.
            if (! isset($array[$key]) || ! is_array($array[$key])) {
                $array[$key] = [];
            }

            $array = &$array[$key];
        }

        $array[array_shift($keys)] = $value;

        return $array;
    }

    /**
     * Check if an item or items exist in an array using "dot" notation.
     *
     * code from: https://github.com/laravel/framework/blob/13.x/src/Illuminate/Collections/Arr.php#L517
     *
     * @param  \ArrayAccess|array  $array
     * @param  string|array  $keys
     * @return bool
     */
    public static function has($array, $keys)
    {
        $keys = (array) $keys;

        if (! $array || $keys === []) {
            return false;
        }

        foreach ($keys as $key) {
            $subKeyArray = $array;

            if (static::exists($array, $key)) {
                continue;
            }

            foreach (explode('.', $key) as $segment) {
                if (static::accessible($subKeyArray) && static::exists($subKeyArray, $segment)) {
                    $subKeyArray = $subKeyArray[$segment];
                } else {
                    return false;
                }
            }
        }

        return true;
    }


    /**
     * Determine if the given key exists in the provided array.
     *
     * code from: https://github.com/laravel/framework/blob/13.x/src/Illuminate/Collections/Arr.php#L264
     *
     * @param  \ArrayAccess|array  $array
     * @param  string|int|float  $key
     * @return bool
     */
    public static function exists($array, $key)
    {
        if ($array instanceof \ArrayAccess) {
            return $array->offsetExists($key);
        }

        if (is_float($key) || is_null($key)) {
            $key = (string) $key;
        }

        return array_key_exists($key, $array);
    }

    /**
     * Determine whether the given value is array accessible.
     *
     * code from: https://github.com/laravel/framework/blob/13.x/src/Illuminate/Collections/Arr.php#L28
     *
     * @param  mixed  $value
     * @return bool
     */
    public static function accessible($value)
    {
        return is_array($value) || $value instanceof \ArrayAccess;
    }
}
