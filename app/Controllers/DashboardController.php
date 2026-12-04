<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Conta;
use App\Models\Categoria;
use App\Models\Lancamento;
use App\Models\Meta;
use App\Models\Configuracao;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requerAutenticacao();

        $hoje = new \DateTime();
        $anoAtual = (int)$hoje->format('Y');
        $mesAtual = (int)$hoje->format('m');

        $contaModel = new Conta();
        $lancamentoModel = new Lancamento();
        $metaModel = new Meta();
        $configModel = new Configuracao();

        $saldoTotal = $contaModel->obterSaldoTotal();
        $saldosPorTipo = $contaModel->obterSaldosPorTipo();
        $contas = $contaModel->buscarAtivas();

        $resumoMensal = $lancamentoModel->obterResumoMensal($anoAtual, $mesAtual);
        $ultimosLancamentos = $lancamentoModel->buscarUltimos(10);
        
        $gastosPorCategoria = $lancamentoModel->obterGastosPorCategoria($anoAtual, $mesAtual, 'despesa');
        $receitasPorCategoria = $lancamentoModel->obterGastosPorCategoria($anoAtual, $mesAtual, 'receita');
        
        $metas = $metaModel->buscarAtivas();
        $resumoMetas = $metaModel->obterResumoGeral();
        
        $evolucaoPatrimonial = $lancamentoModel->obterEvolucaoPatrimonial(12);
        
        $simboloMoeda = $configModel->obterSimboloMoeda();

        $this->view('dashboard/index', [
            'titulo' => 'Dashboard - FinControl',
            'saldo_total' => $saldoTotal,
            'saldos_por_tipo' => $saldosPorTipo,
            'contas' => $contas,
            'resumo_mensal' => $resumoMensal,
            'ultimos_lancamentos' => $ultimosLancamentos,
            'gastos_por_categoria' => $gastosPorCategoria,
            'receitas_por_categoria' => $receitasPorCategoria,
            'metas' => $metas,
            'resumo_metas' => $resumoMetas,
            'evolucao_patrimonial' => $evolucaoPatrimonial,
            'ano_atual' => $anoAtual,
            'mes_atual' => $mesAtual,
            'simbolo_moeda' => $simboloMoeda,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }
}