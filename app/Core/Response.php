<?php

namespace App\Core;

class Response
{
    private int $codigoStatus = 200;
    private array $headers = [];
    private string $conteudo = '';

    public function __construct()
    {
        $this->headers['Content-Type'] = 'text/html; charset=UTF-8';
    }

    public function definirStatus(int $codigo): self
    {
        $this->codigoStatus = $codigo;
        return $this;
    }

    public function obterStatus(): int
    {
        return $this->codigoStatus;
    }

    public function definirHeader(string $nome, string $valor): self
    {
        $this->headers[$nome] = $valor;
        return $this;
    }

    public function obterHeader(string $nome): ?string
    {
        return $this->headers[$nome] ?? null;
    }

    public function definirConteudo(string $conteudo): self
    {
        $this->conteudo = $conteudo;
        return $this;
    }

    public function obterConteudo(): string
    {
        return $this->conteudo;
    }

    public function json(mixed $dados, int $status = 200): self
    {
        $this->definirStatus($status);
        $this->definirHeader('Content-Type', 'application/json; charset=UTF-8');
        $this->conteudo = json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return $this;
    }

    public function redirecionar(string $url, int $status = 302): self
    {
        $basePath = $this->detectarBasePath();
        if ($basePath !== '' && !str_starts_with($url, 'http') && !str_starts_with($url, $basePath)) {
            $url = $basePath . $url;
        }
        $this->definirStatus($status);
        $this->definirHeader('Location', $url);
        $this->conteudo = "<html><head><meta http-equiv='refresh' content='0;url={$url}'></head><body>Redirecionando para <a href='{$url}'>{$url}</a></body></html>";
        return $this;
    }

    private function detectarBasePath(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($scriptName));
        $dir = $dir === '/' ? '' : rtrim($dir, '/');

        if ($dir !== '') {
            return $dir;
        }

        $configurado = $_ENV['APP_BASE_PATH'] ?? '';
        if ($configurado !== '') {
            $configurado = '/' . trim($configurado, '/');
        }

        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        if ($configurado !== '' && str_starts_with($uri, $configurado)) {
            return $configurado;
        }

        return '';
    }

    public function view(string $arquivoView, array $dados = []): self
    {
        $this->conteudo = $this->renderizarView($arquivoView, $dados);
        return $this;
    }

    private function renderizarView(string $arquivoView, array $dados): string
    {
        $caminhoView = __DIR__ . "/../Views/{$arquivoView}.php";
        
        if (!file_exists($caminhoView)) {
            throw new \Exception("View não encontrada: {$arquivoView}");
        }

        extract($dados);
        
        ob_start();
        require $caminhoView;
        return ob_get_clean();
    }

    public function enviar(): void
    {
        http_response_code($this->codigoStatus);
        
        foreach ($this->headers as $nome => $valor) {
            header("{$nome}: {$valor}");
        }
        
        echo $this->conteudo;
    }

    public function download(string $caminhoArquivo, ?string $nomeArquivo = null): self
    {
        if (!file_exists($caminhoArquivo)) {
            throw new \Exception("Arquivo não encontrado: {$caminhoArquivo}");
        }

        $nomeArquivo = $nomeArquivo ?? basename($caminhoArquivo);
        
        $this->definirHeader('Content-Type', 'application/octet-stream');
        $this->definirHeader('Content-Disposition', "attachment; filename=\"{$nomeArquivo}\"");
        $this->definirHeader('Content-Length', (string)filesize($caminhoArquivo));
        $this->definirHeader('Cache-Control', 'no-cache, must-revalidate');
        $this->definirHeader('Pragma', 'no-cache');
        
        $this->conteudo = file_get_contents($caminhoArquivo);
        
        return $this;
    }
}