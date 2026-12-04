<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lancamento;
use App\Models\Conta;
use App\Models\Categoria;

class LancamentoController extends Controller
{
    public function index(): void
    {
        $this->requerAutenticacao();

        $lancamentoModel = new Lancamento();
        $contaModel = new Conta();
        $categoriaModel = new Categoria();

        $mes = (int)($this->requisicao->obterGet('mes') ?? date('m'));
        $ano = (int)($this->requisicao->obterGet('ano') ?? date('Y'));
        $tipoFiltro = $this->requisicao->obterGet('tipo');
        $contaFiltro = $this->requisicao->obterGet('conta_id');
        $categoriaFiltro = $this->requisicao->obterGet('categoria_id');

        $filtros = [];
        if ($tipoFiltro) $filtros['tipo'] = $tipoFiltro;
        if ($contaFiltro) $filtros['conta_id'] = (int)$contaFiltro;
        if ($categoriaFiltro) $filtros['categoria_id'] = (int)$categoriaFiltro;

        $lancamentos = $lancamentoModel->buscarPorMes($ano, $mes, $filtros);
        $resumo = $lancamentoModel->obterResumoMensal($ano, $mes);
        $contas = $contaModel->buscarAtivas();
        $categoriasReceita = $categoriaModel->buscarReceitas();
        $categoriasDespesa = $categoriaModel->buscarDespesas();

        $nomesMeses = [1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'];
        $meses = [];
        for ($i = 1; $i <= 12; $i++) {
            $meses[$i] = $nomesMeses[$i];
        }

        $this->view('lancamento/index', [
            'titulo' => 'Lançamentos - FinControl',
            'lancamentos' => $lancamentos,
            'resumo' => $resumo,
            'contas' => $contas,
            'categorias_receita' => $categoriasReceita,
            'categorias_despesa' => $categoriasDespesa,
            'mes_atual' => $mes,
            'ano_atual' => $ano,
            'meses' => $meses,
            'tipo_filtro' => $tipoFiltro,
            'conta_filtro' => $contaFiltro,
            'categoria_filtro' => $categoriaFiltro,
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
        $categoriaModel = new Categoria();
        $contas = $contaModel->buscarAtivas();
        $categoriasReceita = $categoriaModel->buscarReceitas();
        $categoriasDespesa = $categoriaModel->buscarDespesas();

        $tipo = $this->requisicao->obterGet('tipo') ?? 'despesa';
        $contaId = $this->requisicao->obterGet('conta_id');
        $data = $this->requisicao->obterGet('data') ?? date('Y-m-d');

        $this->view('lancamento/criar', [
            'titulo' => 'Novo Lançamento - FinControl',
            'contas' => $contas,
            'categorias_receita' => $categoriasReceita,
            'categorias_despesa' => $categoriasDespesa,
            'tipo_padrao' => $tipo,
            'conta_padrao' => $contaId,
            'data_padrao' => $data,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarCriar(): void
    {
        $erros = $this->validarRequisicao([
            'descricao' => 'required|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data_lancamento' => 'required|date',
            'tipo' => 'required',
            'conta_id' => 'required|numeric',
            'categoria_id' => 'required|numeric'
        ]);

        $tipo = $this->requisicao->obterPost('tipo');
        
        if ($tipo === 'transferencia') {
            $errosTransferencia = $this->validarRequisicao([
                'conta_destino_id' => 'required|numeric'
            ]);
            $erros = array_merge($erros, $errosTransferencia);
        }

        if (!empty($erros)) {
            $this->flashErro('Preencha todos os campos corretamente');
            $this->back()->enviar();
            return;
        }

        $dados = [
            'descricao' => $this->requisicao->obterPost('descricao'),
            'valor' => (float)$this->requisicao->obterPost('valor'),
            'data_lancamento' => $this->requisicao->obterPost('data_lancamento'),
            'tipo' => $tipo,
            'conta_id' => (int)$this->requisicao->obterPost('conta_id'),
            'categoria_id' => $tipo === 'transferencia' ? null : (int)$this->requisicao->obterPost('categoria_id'),
            'observacao' => $this->requisicao->obterPost('observacao')
        ];

        if ($tipo === 'transferencia') {
            $dados['conta_destino_id'] = (int)$this->requisicao->obterPost('conta_destino_id');
        }

        $lancamentoModel = new Lancamento();
        
        if ($lancamentoModel->criarComTransacao($dados)) {
            $this->flashSucesso('Lançamento criado com sucesso!');
            $this->redirecionar('/lancamentos')->enviar();
        } else {
            $this->flashErro('Erro ao criar lançamento: ' . implode(', ', $lancamentoModel->obterErros()));
            $this->back()->enviar();
        }
    }

    public function editar(int $id): void
    {
        $this->requerAutenticacao();

        $lancamentoModel = new Lancamento();
        $lancamento = $lancamentoModel->buscarPorId($id);

        if (!$lancamento) {
            $this->flashErro('Lançamento não encontrado');
            $this->redirecionar('/lancamentos')->enviar();
            return;
        }

        if ($this->requisicao->eMetodo('POST')) {
            $this->processarEditar($id);
            return;
        }

        $contaModel = new Conta();
        $categoriaModel = new Categoria();
        $contas = $contaModel->buscarAtivas();
        $categoriasReceita = $categoriaModel->buscarReceitas();
        $categoriasDespesa = $categoriaModel->buscarDespesas();

        $this->view('lancamento/editar', [
            'titulo' => 'Editar Lançamento - FinControl',
            'lancamento' => $lancamento,
            'contas' => $contas,
            'categorias_receita' => $categoriasReceita,
            'categorias_despesa' => $categoriasDespesa,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    private function processarEditar(int $id): void
    {
        $erros = $this->validarRequisicao([
            'descricao' => 'required|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data_lancamento' => 'required|date',
            'tipo' => 'required',
            'conta_id' => 'required|numeric',
            'categoria_id' => 'required|numeric'
        ]);

        $tipo = $this->requisicao->obterPost('tipo');
        
        if ($tipo === 'transferencia') {
            $errosTransferencia = $this->validarRequisicao([
                'conta_destino_id' => 'required|numeric'
            ]);
            $erros = array_merge($erros, $errosTransferencia);
        }

        if (!empty($erros)) {
            $this->flashErro('Preencha todos os campos corretamente');
            $this->back()->enviar();
            return;
        }

        $dados = [
            'descricao' => $this->requisicao->obterPost('descricao'),
            'valor' => (float)$this->requisicao->obterPost('valor'),
            'data_lancamento' => $this->requisicao->obterPost('data_lancamento'),
            'tipo' => $tipo,
            'conta_id' => (int)$this->requisicao->obterPost('conta_id'),
            'categoria_id' => $tipo === 'transferencia' ? null : (int)$this->requisicao->obterPost('categoria_id'),
            'observacao' => $this->requisicao->obterPost('observacao')
        ];

        if ($tipo === 'transferencia') {
            $dados['conta_destino_id'] = (int)$this->requisicao->obterPost('conta_destino_id');
        }

        $lancamentoModel = new Lancamento();
        
        if ($lancamentoModel->atualizarComTransacao($id, $dados)) {
            $this->flashSucesso('Lançamento atualizado com sucesso!');
            $this->redirecionar('/lancamentos')->enviar();
        } else {
            $this->flashErro('Erro ao atualizar lançamento: ' . implode(', ', $lancamentoModel->obterErros()));
            $this->back()->enviar();
        }
    }

    public function excluir(int $id): void
    {
        $this->requerAutenticacao();

        $lancamentoModel = new Lancamento();
        
        if ($lancamentoModel->excluirComTransacao($id)) {
            $this->flashSucesso('Lançamento excluído com sucesso!');
        } else {
            $this->flashErro('Erro ao excluir lançamento: ' . implode(', ', $lancamentoModel->obterErros()));
        }

        $this->redirecionar('/lancamentos')->enviar();
    }
}