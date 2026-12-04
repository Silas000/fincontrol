<?php

namespace App\Models;

use App\Core\Model;

class Conta extends Model
{
    protected string $tabela = 'contas';
    protected array $colunas = ['nome', 'tipo', 'saldo_inicial', 'saldo_atual', 'cor', 'icone', 'ativa'];

    protected function validar(): bool
    {
        $this->erros = [];

        if (empty($this->dados['nome'])) {
            $this->adicionarErro('nome', 'O nome da conta é obrigatório');
        }

        if (empty($this->dados['tipo'])) {
            $this->adicionarErro('tipo', 'O tipo da conta é obrigatório');
        }

        $tiposValidos = ['carteira', 'conta_corrente', 'poupanca', 'investimento', 'cartao_credito', 'outro'];
        if (!in_array($this->dados['tipo'], $tiposValidos)) {
            $this->adicionarErro('tipo', 'Tipo de conta inválido');
        }

        if (!isset($this->dados['saldo_inicial']) || !is_numeric($this->dados['saldo_inicial'])) {
            $this->adicionarErro('saldo_inicial', 'Saldo inicial inválido');
        }

        if (!isset($this->dados['saldo_atual']) || !is_numeric($this->dados['saldo_atual'])) {
            $this->adicionarErro('saldo_atual', 'Saldo atual inválido');
        }

        return empty($this->erros);
    }

    public function buscarAtivas(): array
    {
        return $this->buscarTodos(['ativa' => 1], 'nome');
    }

    public function buscarPorTipo(string $tipo): array
    {
        return $this->buscarTodos(['tipo' => $tipo, 'ativa' => 1], 'nome');
    }

    public function atualizarSaldo(int $id, float $novoSaldo): bool
    {
        return $this->atualizar($id, ['saldo_atual' => $novoSaldo]);
    }

    public function incrementarSaldo(int $id, float $valor): bool
    {
        $conta = $this->buscarPorId($id);
        if (!$conta) {
            return false;
        }
        return $this->atualizarSaldo($id, (float)$conta['saldo_atual'] + $valor);
    }

    public function decrementarSaldo(int $id, float $valor): bool
    {
        $conta = $this->buscarPorId($id);
        if (!$conta) {
            return false;
        }
        return $this->atualizarSaldo($id, (float)$conta['saldo_atual'] - $valor);
    }

    public function obterSaldoTotal(): float
    {
        $sql = "SELECT SUM(saldo_atual) as total FROM {$this->tabela} WHERE ativa = 1";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return (float)($resultado['total'] ?? 0);
    }

    public function obterSaldosPorTipo(): array
    {
        $sql = "SELECT tipo, SUM(saldo_atual) as total FROM {$this->tabela} WHERE ativa = 1 GROUP BY tipo";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute();
        $resultados = $stmt->fetchAll();
        
        $saldos = [];
        foreach ($resultados as $row) {
            $saldos[$row['tipo']] = (float)$row['total'];
        }
        return $saldos;
    }

    public function obterTiposConta(): array
    {
        return [
            'carteira' => 'Carteira',
            'conta_corrente' => 'Conta Corrente',
            'poupanca' => 'Poupança',
            'investimento' => 'Investimento',
            'cartao_credito' => 'Cartão de Crédito',
            'outro' => 'Outro'
        ];
    }

    public function obterIconesDisponiveis(): array
    {
        return [
            'bi-wallet' => 'Carteira',
            'bi-credit-card' => 'Cartão',
            'bi-bank' => 'Banco',
            'bi-building' => 'Prédio',
            'bi-graph-up' => 'Gráfico',
            'bi-piggy-bank' => 'Cofrinho',
            'bi-cash' => 'Dinheiro',
            'bi-coin' => 'Moeda',
            'bi-safe' => 'Cofre',
            'bi-credit-card-2-front' => 'Cartão Frente',
            'bi-credit-card-2-back' => 'Cartão Verso'
        ];
    }
}