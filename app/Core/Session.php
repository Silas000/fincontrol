<?php

namespace App\Core;

class Session
{
    private static bool $iniciada = false;

    public static function iniciar(): void
    {
        if (self::$iniciada) {
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            $tempoVida = (int)($_ENV['SESSION_LIFETIME'] ?? 7200);
            $caminho = self::detectarCaminhoSessao();
            $dominio = $_ENV['SESSION_DOMAIN'] ?? '';
            $seguro = (bool)($_ENV['SESSION_SECURE'] ?? false);
            $httponly = (bool)($_ENV['SESSION_HTTPONLY'] ?? true);
            $samesite = $_ENV['SESSION_SAMESITE'] ?? 'lax';

            session_set_cookie_params([
                'lifetime' => $tempoVida,
                'path' => $caminho,
                'domain' => $dominio,
                'secure' => $seguro,
                'httponly' => $httponly,
                'samesite' => $samesite
            ]);

            session_start();
        }

        self::$iniciada = true;
        
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    private static function detectarCaminhoSessao(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($scriptName));
        $dir = $dir === '/' ? '' : rtrim($dir, '/');

        if ($dir !== '') {
            return $dir;
        }

        $configurado = $_ENV['SESSION_PATH'] ?? '/';
        $configurado = $configurado !== '' ? '/' . trim($configurado, '/') : '/';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        if ($configurado !== '/' && str_starts_with($uri, $configurado)) {
            return $configurado;
        }

        return '/';
    }

    public static function obter(string $chave, mixed $padrao = null): mixed
    {
        self::iniciar();
        return $_SESSION[$chave] ?? $padrao;
    }

    public static function definir(string $chave, mixed $valor): void
    {
        self::iniciar();
        $_SESSION[$chave] = $valor;
    }

    public static function existe(string $chave): bool
    {
        self::iniciar();
        return isset($_SESSION[$chave]);
    }

    public static function remover(string $chave): void
    {
        self::iniciar();
        unset($_SESSION[$chave]);
    }

    public static function limpar(): void
    {
        self::iniciar();
        $_SESSION = [];
    }

    public static function destruir(): void
    {
        self::iniciar();
        session_destroy();
        self::$iniciada = false;
    }

    public static function obterId(): string
    {
        self::iniciar();
        return session_id();
    }

    public static function regenerarId(bool $deletarAntiga = false): void
    {
        self::iniciar();
        session_regenerate_id($deletarAntiga);
    }

    public static function flash(string $chave, mixed $valor = null): mixed
    {
        self::iniciar();
        
        if ($valor !== null) {
            $_SESSION['_flash'][$chave] = $valor;
            return null;
        }

        $valor = $_SESSION['_flash'][$chave] ?? null;
        unset($_SESSION['_flash'][$chave]);
        return $valor;
    }

    public static function temFlash(string $chave): bool
    {
        self::iniciar();
        return isset($_SESSION['_flash'][$chave]);
    }

    public static function obterCsrfToken(): string
    {
        self::iniciar();
        return $_SESSION['csrf_token'] ?? '';
    }

    public static function validarCsrf(string $token): bool
    {
        self::iniciar();
        $tokenSessao = $_SESSION['csrf_token'] ?? '';
        return !empty($tokenSessao) && hash_equals($tokenSessao, $token);
    }
}