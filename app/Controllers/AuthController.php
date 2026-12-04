<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Configuracao;

class AuthController extends Controller
{
    public function login(): void
    {
        if ($this->estaAutenticado()) {
            $this->redirecionar('/')->enviar();
            return;
        }

        if ($this->requisicao->eMetodo('POST')) {
            $this->processarLogin();
            return;
        }

        $this->view('auth/login', [
            'titulo' => 'Login - FinControl',
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarLogin(): void
    {
        $erros = $this->validarRequisicao([
            'senha' => 'required'
        ]);

        if (!empty($erros)) {
            $this->flashErro('Senha incorreta');
            $this->back()->enviar();
            return;
        }

        $senha = $this->requisicao->obterPost('senha');
        $configModel = new Configuracao();

        if ($configModel->verificarSenhaAdmin($senha)) {
            $this->fazerLogin();
            $this->flashSucesso('Login realizado com sucesso!');
            $this->redirecionar('/')->enviar();
        } else {
            $this->flashErro('Senha incorreta');
            $this->back()->enviar();
        }
    }

    public function logout(): void
    {
        $this->fazerLogout();
        $this->flashSucesso('Logout realizado com sucesso!');
        $this->redirecionar('/login')->enviar();
    }

    public function alterarSenha(): void
    {
        $this->requerAutenticacao();

        if ($this->requisicao->eMetodo('POST')) {
            $this->processarAlterarSenha();
            return;
        }

        $this->view('auth/alterar-senha', [
            'titulo' => 'Alterar Senha - FinControl',
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarAlterarSenha(): void
    {
        $erros = $this->validarRequisicao([
            'senha_atual' => 'required',
            'nova_senha' => 'required|min:6',
            'confirmar_senha' => 'required'
        ]);

        if (!empty($erros)) {
            $this->flashErro('Preencha todos os campos corretamente');
            $this->back()->enviar();
            return;
        }

        $senhaAtual = $this->requisicao->obterPost('senha_atual');
        $novaSenha = $this->requisicao->obterPost('nova_senha');
        $confirmarSenha = $this->requisicao->obterPost('confirmar_senha');

        $configModel = new Configuracao();

        if (!$configModel->verificarSenhaAdmin($senhaAtual)) {
            $this->flashErro('Senha atual incorreta');
            $this->back()->enviar();
            return;
        }

        if ($novaSenha !== $confirmarSenha) {
            $this->flashErro('As novas senhas não coincidem');
            $this->back()->enviar();
            return;
        }

        if ($configModel->alterarSenhaAdmin($novaSenha)) {
            $this->flashSucesso('Senha alterada com sucesso!');
            $this->redirecionar('/')->enviar();
        } else {
            $this->flashErro('Erro ao alterar senha');
            $this->back()->enviar();
        }
    }
}