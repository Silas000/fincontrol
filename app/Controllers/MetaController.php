<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Meta;

class MetaController extends Controller
{
    public function index(): void
    {
        $this->requerAutenticacao();

        $metaModel = new Meta();
        $metas = $metaModel->buscarAtivas();
        $resumo = $metaModel->obterResumoGeral();

        $metasComProgresso = [];
        foreach ($metas as $meta) {
            $progresso = $metaModel->obterProgresso($meta['id']);
            $metasComProgresso[] = array_merge($meta, $progresso);
        }

        $this->view('meta/index', [
            'titulo' => 'Metas Financeiras - FinControl',
            'metas' => $metasComProgresso,
            'resumo' => $resumo,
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

        $this->view('meta/criar', [
            'titulo' => 'Nova Meta - FinControl',
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarCriar(): void
    {
        $erros = $this->validarRequisicao([
            'nome' => 'required|max:150',
            'valor_alvo' => 'required|numeric|min:0.01',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date',
            'cor' => 'required',
            'icone' => 'required'
        ]);

        if (!empty($erros)) {
            $this->flashErro('Preencha todos os campos corretamente');
            $this->back()->enviar();
            return;
        }

        $dataInicio = $this->requisicao->obterPost('data_inicio');
        $dataFim = $this->requisicao->obterPost('data_fim');
        
        if (strtotime($dataInicio) > strtotime($dataFim)) {
            $this->flashErro('A data de fim deve ser posterior à data de início');
            $this->back()->enviar();
            return;
        }

        $dados = [
            'nome' => $this->requisicao->obterPost('nome'),
            'descricao' => $this->requisicao->obterPost('descricao'),
            'valor_alvo' => (float)$this->requisicao->obterPost('valor_alvo'),
            'valor_atual' => (float)($this->requisicao->obterPost('valor_atual') ?? 0),
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim,
            'cor' => $this->requisicao->obterPost('cor'),
            'icone' => $this->requisicao->obterPost('icone'),
            'ativa' => 1
        ];

        $metaModel = new Meta();
        
        if ($metaModel->criar($dados)) {
            $this->flashSucesso('Meta criada com sucesso!');
            $this->redirecionar('/metas')->enviar();
        } else {
            $this->flashErro('Erro ao criar meta: ' . implode(', ', $metaModel->obterErros()));
            $this->back()->enviar();
        }
    }

    public function editar(int $id): void
    {
        $this->requerAutenticacao();

        $metaModel = new Meta();
        $meta = $metaModel->buscarPorId($id);

        if (!$meta) {
            $this->flashErro('Meta não encontrada');
            $this->redirecionar('/metas')->enviar();
            return;
        }

        if ($this->requisicao->eMetodo('POST')) {
            $this->processarEditar($id);
            return;
        }

        $progresso = $metaModel->obterProgresso($id);

        $this->view('meta/editar', [
            'titulo' => 'Editar Meta - FinControl',
            'meta' => $meta,
            'progresso' => $progresso,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarEditar(int $id): void
    {
        $erros = $this->validarRequisicao([
            'nome' => 'required|max:150',
            'valor_alvo' => 'required|numeric|min:0.01',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date',
            'cor' => 'required',
            'icone' => 'required'
        ]);

        if (!empty($erros)) {
            $this->flashErro('Preencha todos os campos corretamente');
            $this->back()->enviar();
            return;
        }

        $dataInicio = $this->requisicao->obterPost('data_inicio');
        $dataFim = $this->requisicao->obterPost('data_fim');
        
        if (strtotime($dataInicio) > strtotime($dataFim)) {
            $this->flashErro('A data de fim deve ser posterior à data de início');
            $this->back()->enviar();
            return;
        }

        $dados = [
            'nome' => $this->requisicao->obterPost('nome'),
            'descricao' => $this->requisicao->obterPost('descricao'),
            'valor_alvo' => (float)$this->requisicao->obterPost('valor_alvo'),
            'valor_atual' => (float)$this->requisicao->obterPost('valor_atual'),
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim,
            'cor' => $this->requisicao->obterPost('cor'),
            'icone' => $this->requisicao->obterPost('icone'),
            'ativa' => $this->requisicao->obterPost('ativa') ? 1 : 0
        ];

        $metaModel = new Meta();
        
        if ($metaModel->atualizar($id, $dados)) {
            $this->flashSucesso('Meta atualizada com sucesso!');
            $this->redirecionar('/metas')->enviar();
        } else {
            $this->flashErro('Erro ao atualizar meta');
            $this->back()->enviar();
        }
    }

    public function excluir(int $id): void
    {
        $this->requerAutenticacao();

        $metaModel = new Meta();
        
        if ($metaModel->excluir($id)) {
            $this->flashSucesso('Meta excluída com sucesso!');
        } else {
            $this->flashErro('Erro ao excluir meta');
        }

        $this->redirecionar('/metas')->enviar();
    }

    public function atualizarProgresso(int $id): void
    {
        $this->requerAutenticacao();

        if (!$this->requisicao->eMetodo('POST')) {
            $this->redirecionar('/metas')->enviar();
            return;
        }

        $valor = (float)$this->requisicao->obterPost('valor');
        
        $metaModel = new Meta();
        
        if ($metaModel->atualizarProgresso($id, $valor)) {
            $this->flashSucesso('Progresso atualizado com sucesso!');
        } else {
            $this->flashErro('Erro ao atualizar progresso');
        }

        $this->redirecionar('/metas')->enviar();
    }
}