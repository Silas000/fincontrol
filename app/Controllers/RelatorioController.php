<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Lancamento;
use App\Models\Conta;
use App\Models\Categoria;
use App\Models\Configuracao;

class RelatorioController extends Controller
{
    public function index(): void
    {
        $this->requerAutenticacao();

        $lancamentoModel = new Lancamento();
        $contaModel = new Conta();
        $configModel = new Configuracao();

        $ano = (int)($this->requisicao->obterGet('ano') ?? date('Y'));
        $mes = (int)($this->requisicao->obterGet('mes') ?? date('m'));

        $resumoMensal = $lancamentoModel->obterResumoMensal($ano, $mes);
        $gastosPorCategoria = $lancamentoModel->obterGastosPorCategoria($ano, $mes, 'despesa');
        $receitasPorCategoria = $lancamentoModel->obterGastosPorCategoria($ano, $mes, 'receita');
        $evolucaoPatrimonial = $lancamentoModel->obterEvolucaoPatrimonial(12);
        
        $saldosContas = [];
        $contas = $contaModel->buscarAtivas();
        foreach ($contas as $conta) {
            $dataInicio = sprintf('%04d-%02d-01', $ano, $mes);
            $dataFim = date('Y-m-t', strtotime($dataInicio));
            $saldoPeriodo = $lancamentoModel->obterSaldoContaNoPeriodo($conta['id'], $dataInicio, $dataFim);
            $saldosContas[$conta['id']] = [
                'nome' => $conta['nome'],
                'saldo_inicial' => (float)$conta['saldo_atual'] - $saldoPeriodo,
                'saldo_final' => (float)$conta['saldo_atual'],
                'variacao' => $saldoPeriodo
            ];
        }

        $nomesMeses = [1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'];
        $meses = [];
        for ($i = 1; $i <= 12; $i++) {
            $meses[$i] = $nomesMeses[$i];
        }

        $simboloMoeda = $configModel->obterSimboloMoeda();

        $this->view('relatorio/index', [
            'titulo' => 'Relatórios - FinControl',
            'resumo_mensal' => $resumoMensal,
            'gastos_por_categoria' => $gastosPorCategoria,
            'receitas_por_categoria' => $receitasPorCategoria,
            'evolucao_patrimonial' => $evolucaoPatrimonial,
            'saldos_contas' => $saldosContas,
            'ano_atual' => $ano,
            'mes_atual' => $mes,
            'meses' => $meses,
            'simbolo_moeda' => $simboloMoeda,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    public function anual(): void
    {
        $this->requerAutenticacao();

        $lancamentoModel = new Lancamento();
        $configModel = new Configuracao();

        $ano = (int)($this->requisicao->obterGet('ano') ?? date('Y'));

        $resumoAnual = [
            'receitas' => 0,
            'despesas' => 0,
            'saldo' => 0
        ];

        $dadosMensais = [];
        $gastosPorCategoriaAnual = [];
        $receitasPorCategoriaAnual = [];

        for ($mes = 1; $mes <= 12; $mes++) {
            $resumo = $lancamentoModel->obterResumoMensal($ano, $mes);
            $resumoAnual['receitas'] += $resumo['receitas'];
            $resumoAnual['despesas'] += $resumo['despesas'];
            $resumoAnual['saldo'] += $resumo['saldo'];

            $dadosMensais[$mes] = $resumo;

            $gastosMes = $lancamentoModel->obterGastosPorCategoria($ano, $mes, 'despesa');
            foreach ($gastosMes as $gasto) {
                $nome = $gasto['nome'];
                if (!isset($gastosPorCategoriaAnual[$nome])) {
                    $gastosPorCategoriaAnual[$nome] = [
                        'total' => 0,
                        'cor' => $gasto['cor'],
                        'icone' => $gasto['icone']
                    ];
                }
                $gastosPorCategoriaAnual[$nome]['total'] += (float)$gasto['total'];
            }

            $receitasMes = $lancamentoModel->obterGastosPorCategoria($ano, $mes, 'receita');
            foreach ($receitasMes as $receita) {
                $nome = $receita['nome'];
                if (!isset($receitasPorCategoriaAnual[$nome])) {
                    $receitasPorCategoriaAnual[$nome] = [
                        'total' => 0,
                        'cor' => $receita['cor'],
                        'icone' => $receita['icone']
                    ];
                }
                $receitasPorCategoriaAnual[$nome]['total'] += (float)$receita['total'];
            }
        }

        arsort($gastosPorCategoriaAnual);
        arsort($receitasPorCategoriaAnual);

        $evolucaoPatrimonial = $lancamentoModel->obterEvolucaoPatrimonial(12);
        
        $nomesMeses = [1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'];
        $meses = [];
        for ($i = 1; $i <= 12; $i++) {
            $meses[$i] = $nomesMeses[$i];
        }

        $simboloMoeda = $configModel->obterSimboloMoeda();

        $this->view('relatorio/anual', [
            'titulo' => 'Relatório Anual - FinControl',
            'resumo_anual' => $resumoAnual,
            'dados_mensais' => $dadosMensais,
            'gastos_por_categoria' => $gastosPorCategoriaAnual,
            'receitas_por_categoria' => $receitasPorCategoriaAnual,
            'evolucao_patrimonial' => $evolucaoPatrimonial,
            'ano_atual' => $ano,
            'meses' => $meses,
            'simbolo_moeda' => $simboloMoeda,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    public function categoria(): void
    {
        $this->requerAutenticacao();

        $lancamentoModel = new Lancamento();
        $categoriaModel = new Categoria();
        $configModel = new Configuracao();

        $ano = (int)($this->requisicao->obterGet('ano') ?? date('Y'));
        $mes = (int)($this->requisicao->obterGet('mes') ?? date('m'));
        $tipo = $this->requisicao->obterGet('tipo') ?? 'despesa';

        $gastosPorCategoria = $lancamentoModel->obterGastosPorCategoria($ano, $mes, $tipo);
        $categorias = $categoriaModel->buscarPorTipo($tipo);
        
        $nomesMeses = [1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'];
        $meses = [];
        for ($i = 1; $i <= 12; $i++) {
            $meses[$i] = $nomesMeses[$i];
        }

        $simboloMoeda = $configModel->obterSimboloMoeda();

        $this->view('relatorio/categoria', [
            'titulo' => 'Relatório por Categoria - FinControl',
            'gastos_por_categoria' => $gastosPorCategoria,
            'categorias' => $categorias,
            'tipo' => $tipo,
            'ano_atual' => $ano,
            'mes_atual' => $mes,
            'meses' => $meses,
            'simbolo_moeda' => $simboloMoeda,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }

    public function evolucao(): void
    {
        $this->requerAutenticacao();

        $lancamentoModel = new Lancamento();
        $configModel = new Configuracao();

        $meses = (int)($this->requisicao->obterGet('meses') ?? 12);
        $evolucaoPatrimonial = $lancamentoModel->obterEvolucaoPatrimonial($meses);
        
        $simboloMoeda = $configModel->obterSimboloMoeda();

        $this->view('relatorio/evolucao', [
            'titulo' => 'Evolução Patrimonial - FinControl',
            'evolucao_patrimonial' => $evolucaoPatrimonial,
            'meses_periodo' => $meses,
            'simbolo_moeda' => $simboloMoeda,
            'csrf_token' => $this->gerarCsrfToken()
        ])->enviar();
    }
}