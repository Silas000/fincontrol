<?php

namespace App\Core;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

abstract class Controller
{
    protected Request $requisicao;
    protected Response $resposta;
    protected Session $sessao;
    protected array $dadosView = [];

    public function __construct()
    {
        $app = App::obterInstancia();
        $this->requisicao = $app->obterRequisicao();
        $this->resposta = $app->obterResposta();
        $this->sessao = $app->obterSessao();
        $this->dadosView['basePath'] = $this->detectarBasePath();
        $this->dadosView['simbolo_moeda'] = $_ENV['CURRENCY_SYMBOL'] ?? 'R$';
        $this->dadosView['nome_sistema'] = $_ENV['APP_NAME'] ?? 'FinControl';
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

    protected function view(string $arquivo, array $dados = []): Response
    {
        $dadosCompletos = array_merge($this->dadosView, $dados);
        return $this->resposta->view($arquivo, $dadosCompletos);
    }

    protected function json(mixed $dados, int $status = 200): Response
    {
        return $this->resposta->json($dados, $status);
    }

    protected function redirecionar(string $url, int $status = 302): Response
    {
        return $this->resposta->redirecionar($url, $status);
    }

    protected function back(): Response
    {
        $urlAnterior = $this->requisicao->obterHeader('Referer') ?? '/';
        return $this->redirecionar($urlAnterior);
    }

    protected function comDados(array $dados): self
    {
        $this->dadosView = array_merge($this->dadosView, $dados);
        return $this;
    }

    protected function definirDado(string $chave, mixed $valor): self
    {
        $this->dadosView[$chave] = $valor;
        return $this;
    }

    protected function flashSucesso(string $mensagem): self
    {
        Session::flash('sucesso', $mensagem);
        return $this;
    }

    protected function flashErro(string $mensagem): self
    {
        Session::flash('erro', $mensagem);
        return $this;
    }

    protected function flashAviso(string $mensagem): self
    {
        Session::flash('aviso', $mensagem);
        return $this;
    }

    protected function flashInfo(string $mensagem): self
    {
        Session::flash('info', $mensagem);
        return $this;
    }

    protected function obterFlashSucesso(): ?string
    {
        return Session::flash('sucesso');
    }

    protected function obterFlashErro(): ?string
    {
        return Session::flash('erro');
    }

    protected function obterFlashAviso(): ?string
    {
        return Session::flash('aviso');
    }

    protected function obterFlashInfo(): ?string
    {
        return Session::flash('info');
    }

    protected function validarCsrf(): bool
    {
        return $this->requisicao->validarCsrf();
    }

    protected function gerarCsrfToken(): string
    {
        return Session::obterCsrfToken();
    }

    protected function estaAutenticado(): bool
    {
        return Session::existe('autenticado') && Session::obter('autenticado') === true;
    }

    protected function requerAutenticacao(): void
    {
        if (!$this->estaAutenticado()) {
            $this->redirecionar('/login')->enviar();
            exit;
        }
    }

    protected function fazerLogin(): void
    {
        Session::definir('autenticado', true);
        Session::definir('ultimo_acesso', time());
        Session::regenerarId(true);
    }

    protected function fazerLogout(): void
    {
        Session::destruir();
    }

    protected function validarRequisicao(array $regras, ?array $dados = null): array
    {
        $dados = $dados ?? $this->requisicao->obterTodos();
        $erros = [];

        foreach ($regras as $campo => $regra) {
            $valor = $dados[$campo] ?? null;
            $regrasCampo = explode('|', $regra);

            foreach ($regrasCampo as $regraCampo) {
                if ($regraCampo === 'required' && (is_null($valor) || $valor === '')) {
                    $erros[$campo][] = "O campo {$campo} é obrigatório";
                    break;
                }

                if ($valor === '' || is_null($valor)) {
                    continue;
                }

                if (str_starts_with($regraCampo, 'min:')) {
                    $min = (int)substr($regraCampo, 4);
                    if (is_string($valor) && strlen($valor) < $min) {
                        $erros[$campo][] = "O campo {$campo} deve ter no mínimo {$min} caracteres";
                    }
                    if (is_numeric($valor) && (float)$valor < $min) {
                        $erros[$campo][] = "O campo {$campo} deve ser maior ou igual a {$min}";
                    }
                }

                if (str_starts_with($regraCampo, 'max:')) {
                    $max = (int)substr($regraCampo, 4);
                    if (is_string($valor) && strlen($valor) > $max) {
                        $erros[$campo][] = "O campo {$campo} deve ter no máximo {$max} caracteres";
                    }
                    if (is_numeric($valor) && (float)$valor > $max) {
                        $erros[$campo][] = "O campo {$campo} deve ser menor ou igual a {$max}";
                    }
                }

                if ($regraCampo === 'email' && !filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                    $erros[$campo][] = "O campo {$campo} deve ser um e-mail válido";
                }

                if ($regraCampo === 'numeric' && !is_numeric($valor)) {
                    $erros[$campo][] = "O campo {$campo} deve ser numérico";
                }

                if ($regraCampo === 'date' && !$this->validarData($valor)) {
                    $erros[$campo][] = "O campo {$campo} deve ser uma data válida";
                }

                if ($regraCampo === 'boolean' && !in_array($valor, [true, false, 'true', 'false', 1, 0, '1', '0'], true)) {
                    $erros[$campo][] = "O campo {$campo} deve ser um valor booleano";
                }
            }
        }

        return $erros;
    }

    private function validarData(string $data): bool
    {
        $formatos = ['Y-m-d', 'd/m/Y', 'd-m-Y'];
        foreach ($formatos as $formato) {
            $d = \DateTime::createFromFormat($formato, $data);
            if ($d && $d->format($formato) === $data) {
                return true;
            }
        }
        return false;
    }

    protected function formatarValor(mixed $valor): string
    {
        return number_format((float)$valor, 2, ',', '.');
    }

    protected function formatarData(string $data, ?string $formato = null): string
    {
        $formato = $formato ?? ($_ENV['DATE_FORMAT'] ?? 'd/m/Y');
        try {
            return (new \DateTime($data))->format($formato);
        } catch (\Exception) {
            return $data;
        }
    }

    protected function obterSimboloMoeda(): string
    {
        return $_ENV['CURRENCY_SYMBOL'] ?? 'R$';
    }

    protected function url(string $caminho = ''): string
    {
        $basePath = $_ENV['APP_BASE_PATH'] ?? '';
        return $basePath . '/' . ltrim($caminho, '/');
    }

    protected function asset(string $caminho): string
    {
        return $this->url($caminho);
    }
}