<?php

namespace App\Core;

class Request
{
    private array $dadosGet;
    private array $dadosPost;
    private array $arquivos;
    private array $cookies;
    private array $servidor;
    private string $metodo;
    private string $uri;

    public function __construct()
    {
        $this->dadosGet = $_GET;
        $this->dadosPost = $_POST;
        $this->arquivos = $_FILES;
        $this->cookies = $_COOKIE;
        $this->servidor = $_SERVER;
        $this->metodo = $this->obterMetodoHttp();
        $this->uri = $this->obterUriCompleta();
    }

    private function obterMetodoHttp(): string
    {
        return $this->servidor['REQUEST_METHOD'] ?? 'GET';
    }

    private function obterUriCompleta(): string
    {
        $uri = $this->servidor['REQUEST_URI'] ?? '/';
        $basePath = $this->detectarBasePath();

        if ($basePath !== '' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }

        return $uri ?: '/';
    }

    private function detectarBasePath(): string
    {
        $scriptName = $this->servidor['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($scriptName));
        $dir = $dir === '/' ? '' : rtrim($dir, '/');

        // Prioriza o diretório real do script (funciona em Apache e no servidor embutido)
        if ($dir !== '') {
            return $dir;
        }

        $configurado = $_ENV['APP_BASE_PATH'] ?? '';
        if ($configurado !== '') {
            $configurado = '/' . trim($configurado, '/');
        }

        // Fallback: usa configurado apenas se a URI atual começar com ele
        $uri = $this->servidor['REQUEST_URI'] ?? '/';
        if ($configurado !== '' && str_starts_with($uri, $configurado)) {
            return $configurado;
        }

        return '';
    }

    public function obterMetodo(): string
    {
        return $this->metodo;
    }

    public function obterUri(): string
    {
        return $this->uri;
    }

    public function obterGet(?string $chave = null, mixed $padrao = null): mixed
    {
        if ($chave === null) {
            return $this->dadosGet;
        }
        return $this->dadosGet[$chave] ?? $padrao;
    }

    public function obterPost(?string $chave = null, mixed $padrao = null): mixed
    {
        if ($chave === null) {
            return $this->dadosPost;
        }
        return $this->dadosPost[$chave] ?? $padrao;
    }

    public function obterTodos(): array
    {
        return array_merge($this->dadosGet, $this->dadosPost);
    }

    public function obterArquivo(string $chave): ?array
    {
        return $this->arquivos[$chave] ?? null;
    }

    public function obterCookie(string $chave, mixed $padrao = null): mixed
    {
        return $this->cookies[$chave] ?? $padrao;
    }

    public function obterHeader(string $header, mixed $padrao = null): mixed
    {
        $chave = 'HTTP_' . strtoupper(str_replace('-', '_', $header));
        return $this->servidor[$chave] ?? $padrao;
    }

    public function obterIp(): string
    {
        $headers = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
        
        foreach ($headers as $header) {
            if (!empty($this->servidor[$header])) {
                $ips = explode(',', $this->servidor[$header]);
                return trim($ips[0]);
            }
        }
        return '0.0.0.0';
    }

    public function eAjax(): bool
    {
        return $this->obterHeader('X-Requested-With') === 'XMLHttpRequest';
    }

    public function eMetodo(string $metodo): bool
    {
        return strtoupper($this->metodo) === strtoupper($metodo);
    }

    public function validarCsrf(): bool
    {
        $tokenSessao = $_SESSION['csrf_token'] ?? '';
        $tokenRequisicao = $this->obterPost('_token') ?? $this->obterHeader('X-CSRF-TOKEN');
        
        return !empty($tokenSessao) && hash_equals($tokenSessao, $tokenRequisicao);
    }
}