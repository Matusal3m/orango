<?php

namespace Matusalem\Packages\Core;

use Matusalem\Packages\Support\Arr;

class Config
{
    private array $configCache;

    private bool $hasLoadedConfigs = false;

    public function __construct(private string $configRoot) {}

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
        $this->ensureConfigLoad();

        $value = Arr::get($this->configCache, $key, $default);

        if ($value instanceof \Closure) {
            return $value();
        }

        return $value;
    }

    private function ensureConfigLoad(): void
    {
        if ($this->hasLoadedConfigs) return;

        $config = $this->loadConfigs($this->configRoot);

        $this->configCache = $config;

        $this->hasLoadedConfigs = true;
    }
}
