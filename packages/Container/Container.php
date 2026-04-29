<?php

namespace Matusalem\Packages\Container;

use Closure;
use Exception;
use ReflectionClass;
use ReflectionFunction;
use ReflectionNamedType;

class Container
{
    protected static array $registers = [];

    public static function singleton(string $key, mixed $concrete): void
    {
        self::$registers[$key] = [
            'concrete'  => $concrete,
            'singleton' => true,
            'instance'  => null
        ];
    }

    public static function factory(string $key, mixed $concrete): void
    {
        self::$registers[$key] = [
            'concrete'  => $concrete,
            'singleton' => false,
            'instance'  => null
        ];
    }

    public static function resolve(string $key): mixed
    {
        if (isset(self::$registers[$key])) {
            $entry = &self::$registers[$key];

            if ($entry['singleton'] && $entry['instance']) {
                return $entry['instance'];
            }

            $concrete = $entry['concrete'];

            if ($concrete instanceof Closure) {
                $object = $concrete();
            }

            if (is_string($concrete)) {
                $object = self::inject($concrete);
            }

            $object ??= $concrete;

            if ($entry['singleton']) $entry['instance'] = $object;

            return $object;
        }

        if (class_exists($key)) {
            return self::inject($key);
        }

        throw new Exception("Cannot resolve {$key}");
    }

    public static function resolveAndRegister(string $key, mixed $concrete, bool $singleton = true): mixed
    {
        if (! isset(self::$registers[$key])) {
            $singleton ?
                self::singleton($key, $concrete) :
                self::factory($key, $concrete);
        }

        $resolved = self::resolve($key);

        return $resolved;
    }

    /**
     * @param Closure $closure
     * @param array<int,mixed> $bindings
     */
    public static function resolveClosure(Closure $closure, array $bindings): mixed
    {
        $reflection = new ReflectionFunction($closure);

        $args = [];

        foreach ($reflection->getParameters() as $param) {
            $type = $param->getType();
            $paramName = $param->getName();

            if (! $type || ! ($type instanceof ReflectionNamedType)) {
                throw new Exception(
                    "Cannot resolve parameter \$$paramName in closure"
                );
            }

            if ($type->isBuiltin() && isset($bindings[$paramName])) {
                $args[$paramName] = $bindings[$paramName] ;
                continue;
            }

            $args[$paramName] = self::inject($type->getName());
        }

        return $closure(...$args);
    }

    private static function inject(string $class): object
    {
        $reflection = new ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw new Exception("Class {$class} is not instantiable.");
        }

        $constructor = $reflection->getConstructor();

        if (!$constructor) return new $class;

        $dependencies = [];

        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();

            if (! $type || ! ($type instanceof ReflectionNamedType)) {
                throw new Exception(
                    "Cannot resolve parameter \${$param->getName()} in {$class}"
                );
            }

            $dependencies[] = self::resolve($type->getName());
        }

        return $reflection->newInstanceArgs($dependencies);
    }
}

