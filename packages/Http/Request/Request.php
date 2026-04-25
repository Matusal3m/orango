<?php

namespace Matusalem\Packages\Http\Request;

use Matusalem\Packages\Http\Contracts\File;

class Request
{
    protected string $uri;
    protected string $path;

    /**
     * @param array<string,string> $headers
     * @param array<string,array<File>> $files
     * @param array<string,mixed> $parameters
     */
    public function __construct(
        string $uri,
        protected HttpMethod $method = HttpMethod::GET,
        protected array $headers = [],
        protected array $files = [],
        protected array $parameters = [],
    ) {
        $this->uri  = $this->normalizeUri($uri);
        $this->path = $this->extractPath($this->uri);
        $this->headers = $this->normalizeHeaders($headers);
    }

    public static function capture(): Request
    {
        $uri    = $_SERVER['REQUEST_URI'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $headers = function_exists('getallheaders')
            ? getallheaders()
            : [];

        $parameters = [];
        $files = [];

        if (!empty($_GET)) self::injectParams($parameters, $_GET);
        if (!empty($_POST)) self::injectParams($parameters, $_POST);
        if (!empty($_FILES)) self::injectFiles($files);

        return new Request(
            $uri,
            HttpMethod::from($method),
            $headers,
            $files,
            $parameters,
        );
    }

    public function path(): string
    {
        return $this->path;
    }

    public function method(): HttpMethod
    {
        return $this->method;
    }

    /**
     * Merge route params (ex: /users/{id})
     *
     * @param array<int,mixed> $params
     */
    public function setParams(array $params): void
    {
        $this->parameters = array_merge($this->parameters, $params);
    }

    public function get(string $key): mixed
    {
        return $this->parameters[$key] ?? null;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->parameters[$key] ?? $default;
    }

    /**
     * @return array<string,mixed>
     */
    public function all(): array
    {
        return $this->parameters;
    }

    /**
     * @return File|array<File>|null
     */
    public function file(string $key): File|array|null
    {
        return $this->files[$key] ?? null;
    }

    public function header(string $key, mixed $default = null): mixed
    {
        $key = strtolower($key);
        return $this->headers[$key] ?? $default;
    }

    public function isMethod(HttpMethod $method): bool
    {
        return $this->method === $method;
    }

    private function normalizeUri(string $uri): string
    {
        return trim(preg_replace('#/+#', '/', $uri), '/');
    }

    private function extractPath(string $uri): string
    {
        return trim(parse_url($uri, PHP_URL_PATH)) ?? '/';
    }

    /**
     * @param array<string,string> $headers
     * @return array<string,string>
     */
    private function normalizeHeaders(array $headers): array
    {
        $normalized = [];

        foreach ($headers as $key => $value) {
            $normalized[strtolower($key)] = $value;
        }

        return $normalized;
    }

    /**
     * @param array<string,mixed> $parameters
     * @param array<string,mixed> $source
     */
    private static function injectParams(array &$parameters, array $source): void
    {
        foreach ($source as $key => $value) {
            $parameters[$key] = $value;
        }
    }

    /**
     * @param array<string,array<File>> $files
     */
    private static function injectFiles(array &$files): void
    {
        foreach ($_FILES as $i => $file) {
            if (!is_array($file['name'])) {
                $files[$i][] = new File(
                    $file['name'],
                    $file['type'],
                    $file['tmp_name'],
                    $file['error'],
                    $file['size'],
                );
                continue;
            }

            foreach ($file['name'] as $j => $name) {
                $files[$i][$j] = new File(
                    $name,
                    $file['type'][$j],
                    $file['tmp_name'][$j],
                    $file['error'][$j],
                    $file['size'][$j]
                );
            }
        }
    }
}
