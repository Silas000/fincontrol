<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index(): void
    {
        $this->requerAutenticacao();

        $categoriaModel = new Categoria();
        $categorias = $categoriaModel->buscarAtivas();
        $receitas = $categoriaModel->buscarReceitas();
        $despesas = $categoriaModel->buscarDespesas();

        $this->view('categoria/index', [
            'titulo' => 'Categorias - FinControl',
            'categorias' => $categorias,
            'receitas' => $receitas,
            'despesas' => $despesas,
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

        $this->view('categoria/criar', [
            'titulo' => 'Nova Categoria - FinControl',
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarCriar(): void
    {
        $erros = $this->validarRequisicao([
            'nome' => 'required|max:100',
            'tipo' => 'required',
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
            'cor' => $this->requisicao->obterPost('cor'),
            'icone' => $this->requisicao->obterPost('icone'),
            'ativa' => 1
        ];

        $categoriaModel = new Categoria();
        
        if ($categoriaModel->criar($dados)) {
            $this->flashSucesso('Categoria criada com sucesso!');
            $this->redirecionar('/categorias')->enviar();
        } else {
            $this->flashErro('Erro ao criar categoria: ' . implode(', ', $categoriaModel->obterErros()));
            $this->back()->enviar();
        }
    }

    public function editar(int $id): void
    {
        $this->requerAutenticacao();

        $categoriaModel = new Categoria();
        $categoria = $categoriaModel->buscarPorId($id);

        if (!$categoria) {
            $this->flashErro('Categoria não encontrada');
            $this->redirecionar('/categorias')->enviar();
            return;
        }

        if ($this->requisicao->eMetodo('POST')) {
            $this->processarEditar($id);
            return;
        }

        $this->view('categoria/editar', [
            'titulo' => 'Editar Categoria - FinControl',
            'categoria' => $categoria,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarEditar(int $id): void
    {
        $erros = $this->validarRequisicao([
            'nome' => 'required|max:100',
            'tipo' => 'required',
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
            'cor' => $this->requisicao->obterPost('cor'),
            'icone' => $this->requisicao->obterPost('icone'),
            'ativa' => $this->requisicao->obterPost('ativa') ? 1 : 0
        ];

        $categoriaModel = new Categoria();
        
        if ($categoriaModel->atualizar($id, $dados)) {
            $this->flashSucesso('Categoria atualizada com sucesso!');
            $this->redirecionar('/categorias')->enviar();
        } else {
            $this->flashErro('Erro ao atualizar categoria');
            $this->back()->enviar();
        }
    }

    public function excluir(int $id): void
    {
        $this->requerAutenticacao();

        $categoriaModel = new Categoria();
        $categoria = $categoriaModel->buscarPorId($id);

        if (!$categoria) {
            $this->flashErro('Categoria não encontrada');
            $this->redirecionar('/categorias')->enviar();
            return;
        }

        if ($categoriaModel->excluir($id)) {
            $this->flashSucesso('Categoria excluída com sucesso!');
        } else {
            $this->flashErro('Erro ao excluir categoria');
        }

        $this->redirecionar('/categorias')->enviar();
    }
}