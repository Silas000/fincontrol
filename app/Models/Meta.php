<?php

namespace App\Models;

use App\Core\Model;

class Meta extends Model
{
    protected string $tabela = 'metas';
    protected array $colunas = ['nome', 'descricao', 'valor_alvo', 'valor_atual', 'data_inicio', 'data_fim', 'cor', 'icone', 'ativa'];

    protected function validar(): bool
    {
        $this->erros = [];

        if (empty($this->dados['nome'])) {
            $this->adicionarErro('nome', 'O nome da meta é obrigatório');
        }

        if (!isset($this->dados['valor_alvo']) || !is_numeric($this->dados['valor_alvo']) || (float)$this->dados['valor_alvo'] <= 0) {
            $this->adicionarErro('valor_alvo', 'O valor alvo deve ser um número positivo');
        }

        if (empty($this->dados['data_inicio'])) {
            $this->adicionarErro('data_inicio', 'A data de início é obrigatória');
        }

        if (empty($this->dados['data_fim'])) {
            $this->adicionarErro('data_fim', 'A data de fim é obrigatória');
        }

        if (!empty($this->dados['data_inicio']) && !empty($this->dados['data_fim'])) {
            if (strtotime($this->dados['data_inicio']) > strtotime($this->dados['data_fim'])) {
                $this->adicionarErro('data_fim', 'A data de fim deve ser posterior à data de início');
            }
        }

        if (!isset($this->dados['valor_atual']) || !is_numeric($this->dados['valor_atual'])) {
            $this->dados['valor_atual'] = 0;
        }

        return empty($this->erros);
    }

    public function buscarAtivas(): array
    {
        return $this->buscarTodos(['ativa' => 1], 'data_fim');
    }

    public function buscarVencidas(): array
    {
        $hoje = date('Y-m-d');
        return $this->buscarTodos([
            'ativa' => 1,
            'data_fim <' => $hoje
        ], 'data_fim');
    }

    public function buscarProximasVencer(int $dias = 30): array
    {
        $hoje = date('Y-m-d');
        $limite = date('Y-m-d', strtotime("+{$dias} days"));
        
        return $this->buscarTodos([
            'ativa' => 1,
            'data_fim >=' => $hoje,
            'data_fim <=' => $limite
        ], 'data_fim');
    }

    public function obterProgresso(int $id): array
    {
        $meta = $this->buscarPorId($id);
        if (!$meta) {
            return ['percentual' => 0, 'restante' => 0, 'concluida' => false];
        }

        $valorAlvo = (float)$meta['valor_alvo'];
        $valorAtual = (float)$meta['valor_atual'];
        $percentual = $valorAlvo > 0 ? min(100, ($valorAtual / $valorAlvo) * 100) : 0;
        $restante = max(0, $valorAlvo - $valorAtual);
        $concluida = $percentual >= 100;

        return [
            'percentual' => round($percentual, 1),
            'restante' => $restante,
            'concluida' => $concluida,
            'valor_alvo' => $valorAlvo,
            'valor_atual' => $valorAtual
        ];
    }

    public function atualizarProgresso(int $id, float $valor): bool
    {
        return $this->atualizar($id, ['valor_atual' => $valor]);
    }

    public function incrementarProgresso(int $id, float $valor): bool
    {
        $meta = $this->buscarPorId($id);
        if (!$meta) {
            return false;
        }
        $novoValor = (float)$meta['valor_atual'] + $valor;
        return $this->atualizar($id, ['valor_atual' => $novoValor]);
    }

    public function obterResumoGeral(): array
    {
        $metas = $this->buscarAtivas();
        $totalMetas = count($metas);
        $concluidas = 0;
        $emAndamento = 0;
        $vencidas = 0;
        $valorTotalAlvo = 0;
        $valorTotalAtual = 0;

        foreach ($metas as $meta) {
            $progresso = $this->obterProgresso($meta['id']);
            $valorTotalAlvo += $progresso['valor_alvo'];
            $valorTotalAtual += $progresso['valor_atual'];
            
            if ($progresso['concluida']) {
                $concluidas++;
            } elseif (strtotime($meta['data_fim']) < time()) {
                $vencidas++;
            } else {
                $emAndamento++;
            }
        }

        $percentualGeral = $valorTotalAlvo > 0 ? round(($valorTotalAtual / $valorTotalAlvo) * 100, 1) : 0;

        return [
            'total_metas' => $totalMetas,
            'concluidas' => $concluidas,
            'em_andamento' => $emAndamento,
            'vencidas' => $vencidas,
            'valor_total_alvo' => $valorTotalAlvo,
            'valor_total_atual' => $valorTotalAtual,
            'percentual_geral' => $percentualGeral
        ];
    }
}