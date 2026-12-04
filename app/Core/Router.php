<?php

namespace App\Core;

class Router
{
    private array $rotas = [];

    public function get(string $uri, mixed $acao): void
    {
        $this->adicionarRota('GET', $uri, $acao);
    }

    public function post(string $uri, mixed $acao): void
    {
        $this->adicionarRota('POST', $uri, $acao);
    }

    public function put(string $uri, mixed $acao): void
    {
        $this->adicionarRota('PUT', $uri, $acao);
    }

    public function delete(string $uri, mixed $acao): void
    {
        $this->adicionarRota('DELETE', $uri, $acao);
    }

    private function adicionarRota(string $metodo, string $uri, mixed $acao): void
    {
        $padrao = $this->converterParaRegex($uri);
        $this->rotas[] = [
            'metodo' => $metodo,
            'uri' => $uri,
            'padrao' => $padrao,
            'acao' => $acao
        ];
    }

    private function converterParaRegex(string $uri): string
    {
        $padrao = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $uri);
        return '#^' . $padrao . '$#';
    }

    public function despachar(string $uri, string $metodo): void
    {
        $uri = $this->normalizarUri($uri);

        foreach ($this->rotas as $rota) {
            if ($rota['metodo'] !== $metodo) {
                continue;
            }

            if (preg_match($rota['padrao'], $uri, $correspondencias)) {
                $parametros = array_filter($correspondencias, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->executarAcao($rota['acao'], $parametros);
                return;
            }
        }

        $this->rotaNaoEncontrada();
    }

    private function normalizarUri(string $uri): string
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?? '/';
        $uri = rtrim($uri, '/');
        return $uri === '' ? '/' : $uri;
    }

    private function executarAcao($acao, array $parametros): void
    {
        if (is_string($acao)) {
            [$classeControlador, $metodo] = explode('@', $acao);
            $namespaceCompleto = "App\\Controllers\\{$classeControlador}";
            
            if (!class_exists($namespaceCompleto)) {
                throw new \Exception("Controlador {$classeControlador} não encontrado");
            }

            $controlador = new $namespaceCompleto();
            
            if (!method_exists($controlador, $metodo)) {
                throw new \Exception("Método {$metodo} não encontrado no controlador {$classeControlador}");
            }

            call_user_func_array([$controlador, $metodo], $parametros);
        } elseif (is_callable($acao)) {
            call_user_func_array($acao, $parametros);
        }
    }

    private function rotaNaoEncontrada(): void
    {
        http_response_code(404);
        require_once __DIR__ . '/../Views/erros/404.php';
        exit;
    }

    public function gerarUrl(string $nomeRota, array $parametros = []): string
    {
        foreach ($this->rotas as $rota) {
            if (isset($rota['nome']) && $rota['nome'] === $nomeRota) {
                $url = $rota['uri'];
                foreach ($parametros as $chave => $valor) {
                    $url = str_replace("{{$chave}}", $valor, $url);
                }
                return $url;
            }
        }
        return '/';
    }
}