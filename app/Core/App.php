<?php

namespace App\Core;

use App\Core\Router;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use Config\Database;

class App
{
    private static ?self $instancia = null;
    private Router $roteador;
    private Request $requisicao;
    private Response $resposta;
    private Session $sessao;

    private function __construct()
    {
        self::$instancia = $this;
        $this->roteador = new Router();
        $this->requisicao = new Request();
        $this->resposta = new Response();
        $this->sessao = new Session();

        $this->inicializarBanco();
        $this->carregarRotas();
    }

    public static function obterInstancia(): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    private function inicializarBanco(): void
    {
        Database::connect();
    }

    private function carregarRotas(): void
    {
        require_once __DIR__ . '/../../config/routes.php';
    }

    public function executar(): void
    {
        $uri = $this->requisicao->obterUri();
        $metodo = $this->requisicao->obterMetodo();

        try {
            $this->roteador->despachar($uri, $metodo);
        } catch (\Exception $e) {
            $this->tratarErro($e);
        }
    }

    private function tratarErro(\Exception $e): void
    {
        http_response_code(500);
        
        if (isset($_ENV['APP_DEBUG']) && $_ENV['APP_DEBUG'] === 'true') {
            echo "<h1>Erro Interno do Servidor</h1>";
            echo "<p><strong>Mensagem:</strong> {$e->getMessage()}</p>";
            echo "<p><strong>Arquivo:</strong> {$e->getFile()}:{$e->getLine()}</p>";
            echo "<pre>{$e->getTraceAsString()}</pre>";
        } else {
            echo "<h1>Erro Interno do Servidor</h1>";
            echo "<p>Ocorreu um erro inesperado. Tente novamente mais tarde.</p>";
        }
    }

    public function obterRoteador(): Router
    {
        return $this->roteador;
    }

    public function obterRequisicao(): Request
    {
        return $this->requisicao;
    }

    public function obterResposta(): Response
    {
        return $this->resposta;
    }

    public function obterSessao(): Session
    {
        return $this->sessao;
    }
}