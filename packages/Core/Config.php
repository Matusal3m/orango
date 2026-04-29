<?php

namespace Matusalem\Packages\Core;

use Matusalem\Packages\Support\Arr;

class Config
{
    private array $configCache;

    /**
     * @param array<string> $files
     */
    public function __construct(
        string $configRoot,
    ) {
        $config = $this->loadConfigs($configRoot);
        $this->configCache = $config;
    }

    /**
     * @param array<int,mixed> $files
     */
    private function loadConfigs(string $configRoot): array
    {
        $config = [];

        foreach (new \DirectoryIterator($configRoot) as $file) {
            if (! $file->isFile()) continue;

            $configName = str_replace('.php', '', $file->getFilename());
            $config[$configName] = require_once $configRoot . "/$file";
        }

        return $config;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = Arr::get($this->configCache, $key, $default);

        if ($value instanceof \Closure) {
            return $value();
        }

        return $value;
    }

}

