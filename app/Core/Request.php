<?php
// app/Core/Request.php

namespace App\Core;

class Request
{
    private array $getParams;
    private array $postParams;
    private array $files;
    private array $server;
    private ?array $jsonData = null;

    public function __construct()
    {
        $this->getParams = $_GET;
        $this->postParams = $_POST;
        $this->files = $_FILES;
        $this->server = $_SERVER;

        $contentType = $this->server['CONTENT_TYPE'] ?? '';
        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $this->jsonData = $decoded;
            }
        }
    }

    public function method(): string
    {
        $method = $this->server['REQUEST_METHOD'] ?? 'GET';
        if ($method === 'POST' && isset($this->postParams['_method'])) {
            return strtoupper($this->postParams['_method']);
        }
        return strtoupper($method);
    }

    public function isGet(): bool
    {
        return $this->method() === 'GET';
    }

    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }

    public function isAjax(): bool
    {
        $requestedWith = $this->server['HTTP_X_REQUESTED_WITH'] ?? '';
        $accept = $this->server['HTTP_ACCEPT'] ?? '';
        return strtolower($requestedWith) === 'xmlhttprequest' || str_contains($accept, 'application/json');
    }

    public function path(): string
    {
        $uri = $this->server['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        
        // Strip base path if running in subfolder (e.g., /street-coffee/public)
        $scriptName = $this->server['SCRIPT_NAME'] ?? '';
        $baseDir = str_replace('\\', '/', dirname($scriptName));
        if ($baseDir !== '/' && $baseDir !== '.' && str_starts_with($path, $baseDir)) {
            $path = substr($path, strlen($baseDir));
        }

        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->getParams[$key] ?? $default;
    }

    public function post(string $key, mixed $default = null): mixed
    {
        return $this->postParams[$key] ?? $default;
    }

    public function json(string $key = null, mixed $default = null): mixed
    {
        if ($this->jsonData === null) {
            return $default;
        }
        if ($key === null) {
            return $this->jsonData;
        }
        return $this->jsonData[$key] ?? $default;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        if ($this->jsonData !== null && array_key_exists($key, $this->jsonData)) {
            return $this->jsonData[$key];
        }
        if (array_key_exists($key, $this->postParams)) {
            return $this->postParams[$key];
        }
        if (array_key_exists($key, $this->getParams)) {
            return $this->getParams[$key];
        }
        return $default;
    }

    public function all(): array
    {
        if ($this->jsonData !== null) {
            return array_merge($this->getParams, $this->jsonData);
        }
        return array_merge($this->getParams, $this->postParams);
    }

    public function file(string $key): ?array
    {
        if (isset($this->files[$key]) && $this->files[$key]['error'] !== UPLOAD_ERR_NO_FILE) {
            return $this->files[$key];
        }
        return null;
    }

    public function header(string $key, ?string $default = null): ?string
    {
        $normalized = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return $this->server[$normalized] ?? $this->server[$key] ?? $default;
    }

    public function safeReferer(string $fallback = '/dashboard'): string
    {
        $referer = $this->header('referer');
        if (!$referer) {
            return $fallback;
        }

        $parsed = parse_url($referer);
        if ($parsed === false) {
            return $fallback;
        }

        $currentHost = $this->server['HTTP_HOST'] ?? '';
        if (isset($parsed['host'])) {
            $refHost = $parsed['host'] . (isset($parsed['port']) ? ':' . $parsed['port'] : '');
            if ($currentHost === '' || strcasecmp($refHost, $currentHost) !== 0) {
                return $fallback;
            }
        }

        $path = $parsed['path'] ?? '/';
        if (!str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return $fallback;
        }

        $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
        return $path . $query;
    }

    public function ip(): string
    {
        return $this->server['HTTP_X_FORWARDED_FOR'] ?? $this->server['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    public function userAgent(): string
    {
        return $this->server['HTTP_USER_AGENT'] ?? '';
    }
}
