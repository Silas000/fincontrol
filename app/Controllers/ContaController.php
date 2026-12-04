<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Conta;

class ContaController extends Controller
{
    public function index(): void
    {
        $this->requerAutenticacao();

        $contaModel = new Conta();
        $contas = $contaModel->buscarAtivas();
        $saldoTotal = $contaModel->obterSaldoTotal();
        $saldosPorTipo = $contaModel->obterSaldosPorTipo();

        $this->view('conta/index', [
            'titulo' => 'Contas - FinControl',
            'contas' => $contas,
            'saldo_total' => $saldoTotal,
            'saldos_por_tipo' => $saldosPorTipo,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    public function criar(): void
    {
        $this->requerAutenticacao();

        if ($this->requisicao->eMetodo('POST')) {
            $this->processarCriar();
            return;
        }

        $contaModel = new Conta();
        $tipos = $contaModel->obterTiposConta();
        $icones = $contaModel->obterIconesDisponiveis();

        $this->view('conta/criar', [
            'titulo' => 'Nova Conta - FinControl',
            'tipos' => $tipos,
            'icones' => $icones,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarCriar(): void
    {
        $erros = $this->validarRequisicao([
            'nome' => 'required|max:100',
            'tipo' => 'required',
            'saldo_inicial' => 'required|numeric|min:0',
            'cor' => 'required',
            'icone' => 'required'
        ]);

        if (!empty($erros)) {
            $this->flashErro('Preencha todos os campos corretamente');
            $this->back()->enviar();
            return;
        }

        $dados = [
            'nome' => $this->requisicao->obterPost('nome'),
            'tipo' => $this->requisicao->obterPost('tipo'),
            'saldo_inicial' => (float)$this->requisicao->obterPost('saldo_inicial'),
            'saldo_atual' => (float)$this->requisicao->obterPost('saldo_inicial'),
            'cor' => $this->requisicao->obterPost('cor'),
            'icone' => $this->requisicao->obterPost('icone'),
            'ativa' => 1
        ];

        $contaModel = new Conta();
        
        if ($contaModel->criar($dados)) {
            $this->flashSucesso('Conta criada com sucesso!');
            $this->redirecionar('/contas')->enviar();
        } else {
            $this->flashErro('Erro ao criar conta: ' . implode(', ', $contaModel->obterErros()));
            $this->back()->enviar();
        }
    }

    public function editar(int $id): void
    {
        $this->requerAutenticacao();

        $contaModel = new Conta();
        $conta = $contaModel->buscarPorId($id);

        if (!$conta) {
            $this->flashErro('Conta não encontrada');
            $this->redirecionar('/contas')->enviar();
            return;
        }

        if ($this->requisicao->eMetodo('POST')) {
            $this->processarEditar($id);
            return;
        }

        $tipos = $contaModel->obterTiposConta();
        $icones = $contaModel->obterIconesDisponiveis();

        $this->view('conta/editar', [
            'titulo' => 'Editar Conta - FinControl',
            'conta' => $conta,
            'tipos' => $tipos,
            'icones' => $icones,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarEditar(int $id): void
    {
        $erros = $this->validarRequisicao([
            'nome' => 'required|max:100',
            'tipo' => 'required',
            'saldo_atual' => 'required|numeric',
            'cor' => 'required',
            'icone' => 'required'
        ]);

        if (!empty($erros)) {
            $this->flashErro('Preencha todos os campos corretamente');
            $this->back()->enviar();
            return;
        }

        $dados = [
            'nome' => $this->requisicao->obterPost('nome'),
            'tipo' => $this->requisicao->obterPost('tipo'),
            'saldo_atual' => (float)$this->requisicao->obterPost('saldo_atual'),
            'cor' => $this->requisicao->obterPost('cor'),
            'icone' => $this->requisicao->obterPost('icone'),
            'ativa' => $this->requisicao->obterPost('ativa') ? 1 : 0
        ];

        $contaModel = new Conta();
        
        if ($contaModel->atualizar($id, $dados)) {
            $this->flashSucesso('Conta atualizada com sucesso!');
            $this->redirecionar('/contas')->enviar();
        } else {
            $this->flashErro('Erro ao atualizar conta');
            $this->back()->enviar();
        }
    }

    public function excluir(int $id): void
    {
        $this->requerAutenticacao();

        $contaModel = new Conta();
        $conta = $contaModel->buscarPorId($id);

        if (!$conta) {
            $this->flashErro('Conta não encontrada');
            $this->redirecionar('/contas')->enviar();
            return;
        }

        if ($contaModel->excluir($id)) {
            $this->flashSucesso('Conta excluída com sucesso!');
        } else {
            $this->flashErro('Erro ao excluir conta');
        }

        $this->redirecionar('/contas')->enviar();
    }
}