<?php

namespace Matusalem\Packages\Support;

use InvalidArgumentException;

/**
 * Generic Collection class for handling arrays of objects or values.
 *
 * @template T
 */
class Collection
{
    /**
     * Internal storage for collection items
     *
     * @var array<mixed, T>
     */
    protected array $items = [];

    /**
     * Constructor
     *
     * @param array<mixed, T> $items
     */
    public function __construct(array $items = [])
    {
        $this->items = $items;
    }

    /**
     * Re-index collection using a property/key from items
     *
     * Example: $collection->keyBy('id')
     *
     * @param string $key
     * @return Collection<T>
     */
    public function keyBy(string $key): Collection
    {
        $newItems = [];

        foreach ($this->items as $item) {
            if (is_array($item) && array_key_exists($key, $item)) {
                $newItems[$item[$key]] = $item;
                continue;
            }

            if (is_object($item) && isset($item->{$key})) {
                $newItems[$item->{$key}] = $item;
                continue;
            }

            throw new InvalidArgumentException("Key '{$key}' does not exist in item");
        }

        return new static($newItems);
    }

    /**
     * Add item to collection
     *
     * If key is null, item is appended
     *
     * @param T $item
     * @param mixed|null $key
     * @return $this
     */
    public function add(mixed $item, mixed $key = null): self
    {
        if ($key === null) {
            $this->items[] = $item;
            return $this;
        }

        if ($this->hasKey($key)) {
            throw new InvalidArgumentException("The key '{$key}' is already in use");
        }

        $this->items[$key] = $item;

        return $this;
    }

    /**
     * Set item (override if exists)
     *
     * @param T $item
     * @param mixed|null $key
     * @return $this
     */
    public function set(mixed $item, mixed $key = null): self
    {
        if ($key === null) {
            $this->items[] = $item;
            return $this;
        }

        $this->items[$key] = $item;
        return $this;
    }

    /**
     * Check if key exists
     */
    public function hasKey(mixed $key): bool
    {
        return array_key_exists($key, $this->items);
    }

    /**
     * Get item by key
     *
     * @param mixed $key
     * @return T|null
     */
    public function get(mixed $key): mixed
    {
        return $this->items[$key] ?? null;
    }

    /**
     * Remove item by key
     *
     * @param mixed $key
     * @return $this
     */
    public function remove(mixed $key): self
    {
        unset($this->items[$key]);
        return $this;
    }

    /**
     * Get all items
     *
     * @return array<mixed, T>
     */
    public function all(): array
    {
        return $this->items;
    }

    /**
     * Number of items
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * Alias for count()
     */
    public function length(): int
    {
        return $this->count();
    }

    /**
     * Remove and return last item
     *
     * @return T|null
     */
    public function pop(): mixed
    {
        return array_pop($this->items);
    }

    /**
     * Get first item
     *
     * @return T|null
     */
    public function first(): mixed
    {
        return reset($this->items) ?: null;
    }

    /**
     * Get last item
     *
     * @return T|null
     */
    public function last(): mixed
    {
        return end($this->items) ?: null;
    }

    /**
     * Filter items using callback
     *
     * @param callable(T): bool $callback
     * @return static
     */
    public function filter(callable $callback): Collection
    {
        return new self(array_filter($this->items, $callback));
    }

    /**
     * Transform items using callback
     *
     * @template R
     * @param callable(T): R $callback
     * @return Collection<R>
     */
    public function map(callable $callback): Collection
    {
        return new self(array_map($callback, $this->items));
    }

    /**
     * Iterate over items without modifying them.
     *
     * Stops when the callback returs false.
     *
     * @param callable(T, mixed): void $callback
     * @return $this
     */
    public function walk(callable $callback): self
    {
        foreach ($this->items as $key => $item) {
            if ($callback($item, $key) === false) {
                break;
            };
        }

        return $this;
    }

    /**
     * Iterate over items searching for a valid item based on the callback return.
     * Returns when the callback result is true, otherwise null is returned.
     * Stops iterating when the item is finded.
     *
     * @param callable(T, mixed): bool $callback
     * @return T|null
     */
    public function find(callable $callback): mixed
    {
        foreach ($this->items as $key => $item) {
            $value = $callback($item, $key);

            if ($value === true) return $item;
        }

        return null;
    }

    /**
     * Check if collection is empty
     */
    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    /**
     * Clear collection
     *
     * @return $this
     */
    public function clear(): self
    {
        $this->items = [];
        return $this;
    }

    public function slice(int $offset, ?int $length = null): self
    {
        return new static(array_slice($this->items, $offset, $length, true));
    }
}
