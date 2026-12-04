<?php

namespace App\Models;

use App\Core\Model;

class Lancamento extends Model
{
    protected string $tabela = 'lancamentos';
    protected array $colunas = ['descricao', 'valor', 'data_lancamento', 'tipo', 'conta_id', 'conta_destino_id', 'categoria_id', 'observacao'];

    protected function validar(): bool
    {
        $this->erros = [];

        if (empty($this->dados['descricao'])) {
            $this->adicionarErro('descricao', 'A descrição é obrigatória');
        }

        if (!isset($this->dados['valor']) || !is_numeric($this->dados['valor']) || (float)$this->dados['valor'] <= 0) {
            $this->adicionarErro('valor', 'O valor deve ser um número positivo');
        }

        if (empty($this->dados['data_lancamento'])) {
            $this->adicionarErro('data_lancamento', 'A data é obrigatória');
        }

        if (empty($this->dados['tipo'])) {
            $this->adicionarErro('tipo', 'O tipo é obrigatório');
        }

        if (!in_array($this->dados['tipo'], ['receita', 'despesa', 'transferencia'])) {
            $this->adicionarErro('tipo', 'Tipo inválido');
        }

        if (empty($this->dados['conta_id']) || !is_numeric($this->dados['conta_id'])) {
            $this->adicionarErro('conta_id', 'A conta de origem é obrigatória');
        }

        if ($this->dados['tipo'] === 'transferencia') {
            if (empty($this->dados['conta_destino_id']) || !is_numeric($this->dados['conta_destino_id'])) {
                $this->adicionarErro('conta_destino_id', 'A conta de destino é obrigatória para transferências');
            }
            if ((int)$this->dados['conta_id'] === (int)$this->dados['conta_destino_id']) {
                $this->adicionarErro('conta_destino_id', 'A conta de destino deve ser diferente da conta de origem');
            }
        }

        if ($this->dados['tipo'] !== 'transferencia' && empty($this->dados['categoria_id'])) {
            $this->adicionarErro('categoria_id', 'A categoria é obrigatória para receitas e despesas');
        }

        return empty($this->erros);
    }

    public function buscarPorPeriodo(string $dataInicio, string $dataFim, array $filtros = []): array
    {
        $condicoes = [
            'data_lancamento >=' => $dataInicio,
            'data_lancamento <=' => $dataFim
        ];

        $condicoes = array_merge($condicoes, $filtros);

        return $this->buscarTodos($condicoes, 'data_lancamento DESC, created_at DESC');
    }

    public function buscarPorMes(int $ano, int $mes, array $filtros = []): array
    {
        $dataInicio = sprintf('%04d-%02d-01', $ano, $mes);
        $dataFim = date('Y-m-t', strtotime($dataInicio));
        
        return $this->buscarPorPeriodo($dataInicio, $dataFim, $filtros);
    }

    public function buscarUltimos(int $limite = 10): array
    {
        return $this->buscarTodos([], 'data_lancamento DESC, created_at DESC', $limite);
    }

    public function obterTotalPorTipoPeriodo(string $tipo, string $dataInicio, string $dataFim, int $contaId = null): float
    {
        $condicoes = [
            'tipo' => $tipo,
            'data_lancamento >=' => $dataInicio,
            'data_lancamento <=' => $dataFim
        ];

        if ($contaId) {
            $condicoes['conta_id'] = $contaId;
        }

        $sql = "SELECT SUM(valor) as total FROM {$this->tabela} WHERE ";
        $parametros = [];
        $where = [];

        foreach ($condicoes as $coluna => $valor) {
            if (str_ends_with($coluna, '>=') || str_ends_with($coluna, '<=')) {
                $campo = substr($coluna, 0, -2);
                $operador = substr($coluna, -2);
                $where[] = "{$campo} {$operador} :{$campo}_{$operador}";
                $parametros["{$campo}_{$operador}"] = $valor;
            } else {
                $where[] = "{$coluna} = :{$coluna}";
                $parametros[$coluna] = $valor;
            }
        }

        $sql .= implode(' AND ', $where);
        
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($parametros);
        $resultado = $stmt->fetch();
        
        return (float)($resultado['total'] ?? 0);
    }

    public function obterResumoMensal(int $ano, int $mes): array
    {
        $dataInicio = sprintf('%04d-%02d-01', $ano, $mes);
        $dataFim = date('Y-m-t', strtotime($dataInicio));

        $receitas = $this->obterTotalPorTipoPeriodo('receita', $dataInicio, $dataFim);
        $despesas = $this->obterTotalPorTipoPeriodo('despesa', $dataInicio, $dataFim);
        $transferenciasEntrada = $this->obterTotalPorTipoPeriodo('transferencia', $dataInicio, $dataFim);
        
        return [
            'receitas' => $receitas,
            'despesas' => $despesas,
            'transferencias' => $transferenciasEntrada,
            'saldo' => $receitas - $despesas,
            'economia' => $receitas > 0 ? (($receitas - $despesas) / $receitas) * 100 : 0
        ];
    }

    public function obterGastosPorCategoria(int $ano, int $mes, string $tipo = 'despesa'): array
    {
        $dataInicio = sprintf('%04d-%02d-01', $ano, $mes);
        $dataFim = date('Y-m-t', strtotime($dataInicio));

        $sql = "SELECT c.nome, c.cor, c.icone, SUM(l.valor) as total
                FROM {$this->tabela} l
                JOIN categorias c ON l.categoria_id = c.id
                WHERE l.tipo = :tipo
                AND l.data_lancamento >= :data_inicio
                AND l.data_lancamento <= :data_fim
                GROUP BY c.id, c.nome, c.cor, c.icone
                ORDER BY total DESC";
        
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([
            'tipo' => $tipo,
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim
        ]);
        
        return $stmt->fetchAll();
    }

    public function obterEvolucaoPatrimonial(int $meses = 12): array
    {
        $dataFim = date('Y-m-d');
        $dataInicio = date('Y-m-d', strtotime("-{$meses} months"));

        $sql = "SELECT 
                    DATE_FORMAT(data_lancamento, '%Y-%m') as mes,
                    SUM(CASE WHEN tipo = 'receita' THEN valor ELSE 0 END) as receitas,
                    SUM(CASE WHEN tipo = 'despesa' THEN valor ELSE 0 END) as despesas,
                    SUM(CASE WHEN tipo = 'receita' THEN valor ELSE 0 END) - 
                    SUM(CASE WHEN tipo = 'despesa' THEN valor ELSE 0 END) as saldo
                FROM {$this->tabela}
                WHERE data_lancamento >= :data_inicio
                AND data_lancamento <= :data_fim
                GROUP BY DATE_FORMAT(data_lancamento, '%Y-%m')
                ORDER BY mes";
        
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim
        ]);
        
        return $stmt->fetchAll();
    }

    public function obterSaldoContaNoPeriodo(int $contaId, string $dataInicio, string $dataFim): float
    {
        $receitas = $this->obterTotalPorTipoPeriodo('receita', $dataInicio, $dataFim, $contaId);
        $despesas = $this->obterTotalPorTipoPeriodo('despesa', $dataInicio, $dataFim, $contaId);
        $transferenciasEntrada = $this->obterTotalTransferenciasEntrada($contaId, $dataInicio, $dataFim);
        $transferenciasSaida = $this->obterTotalTransferenciasSaida($contaId, $dataInicio, $dataFim);
        
        return $receitas - $despesas + $transferenciasEntrada - $transferenciasSaida;
    }

    private function obterTotalTransferenciasEntrada(int $contaId, string $dataInicio, string $dataFim): float
    {
        $sql = "SELECT SUM(valor) as total FROM {$this->tabela} 
                WHERE tipo = 'transferencia' 
                AND conta_destino_id = :conta_id
                AND data_lancamento >= :data_inicio
                AND data_lancamento <= :data_fim";
        
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([
            'conta_id' => $contaId,
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim
        ]);
        
        $resultado = $stmt->fetch();
        return (float)($resultado['total'] ?? 0);
    }

    private function obterTotalTransferenciasSaida(int $contaId, string $dataInicio, string $dataFim): float
    {
        $sql = "SELECT SUM(valor) as total FROM {$this->tabela} 
                WHERE tipo = 'transferencia' 
                AND conta_id = :conta_id
                AND data_lancamento >= :data_inicio
                AND data_lancamento <= :data_fim";
        
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([
            'conta_id' => $contaId,
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim
        ]);
        
        $resultado = $stmt->fetch();
        return (float)($resultado['total'] ?? 0);
    }

    public function criarComTransacao(array $dados): bool
    {
        $this->iniciarTransacao();
        
        try {
            $resultado = $this->criar($dados);
            
            if (!$resultado) {
                $this->reverterTransacao();
                return false;
            }

            $lancamentoId = $this->obterUltimoId();
            $tipo = $dados['tipo'];
            $contaId = (int)$dados['conta_id'];
            $valor = (float)$dados['valor'];

            $contaModel = new Conta();

            if ($tipo === 'receita') {
                $contaModel->incrementarSaldo($contaId, $valor);
            } elseif ($tipo === 'despesa') {
                $contaModel->decrementarSaldo($contaId, $valor);
            } elseif ($tipo === 'transferencia') {
                $contaDestinoId = (int)$dados['conta_destino_id'];
                $contaModel->decrementarSaldo($contaId, $valor);
                $contaModel->incrementarSaldo($contaDestinoId, $valor);
            }

            $this->confirmarTransacao();
            return true;
        } catch (\Exception $e) {
            $this->reverterTransacao();
            $this->adicionarErro('sistema', 'Erro ao criar lançamento: ' . $e->getMessage());
            return false;
        }
    }

    public function atualizarComTransacao(int $id, array $dados): bool
    {
        $antigo = $this->buscarPorId($id);
        if (!$antigo) {
            $this->adicionarErro('sistema', 'Lançamento não encontrado');
            return false;
        }

        $this->iniciarTransacao();
        
        try {
            $resultado = $this->atualizar($id, $dados);
            
            if (!$resultado) {
                $this->reverterTransacao();
                return false;
            }

            $contaModel = new Conta();
            
            $this->reverterEfeitoLancamento($antigo, $contaModel);
            $this->aplicarEfeitoLancamento($dados, $contaModel);

            $this->confirmarTransacao();
            return true;
        } catch (\Exception $e) {
            $this->reverterTransacao();
            $this->adicionarErro('sistema', 'Erro ao atualizar lançamento: ' . $e->getMessage());
            return false;
        }
    }

    public function excluirComTransacao(int $id): bool
    {
        $lancamento = $this->buscarPorId($id);
        if (!$lancamento) {
            $this->adicionarErro('sistema', 'Lançamento não encontrado');
            return false;
        }

        $this->iniciarTransacao();
        
        try {
            $resultado = $this->excluir($id);
            
            if (!$resultado) {
                $this->reverterTransacao();
                return false;
            }

            $contaModel = new Conta();
            $this->reverterEfeitoLancamento($lancamento, $contaModel);

            $this->confirmarTransacao();
            return true;
        } catch (\Exception $e) {
            $this->reverterTransacao();
            $this->adicionarErro('sistema', 'Erro ao excluir lançamento: ' . $e->getMessage());
            return false;
        }
    }

    private function reverterEfeitoLancamento(array $lancamento, Conta $contaModel): void
    {
        $tipo = $lancamento['tipo'];
        $contaId = (int)$lancamento['conta_id'];
        $valor = (float)$lancamento['valor'];

        if ($tipo === 'receita') {
            $contaModel->decrementarSaldo($contaId, $valor);
        } elseif ($tipo === 'despesa') {
            $contaModel->incrementarSaldo($contaId, $valor);
        } elseif ($tipo === 'transferencia') {
            $contaDestinoId = (int)$lancamento['conta_destino_id'];
            $contaModel->incrementarSaldo($contaId, $valor);
            $contaModel->decrementarSaldo($contaDestinoId, $valor);
        }
    }

    private function aplicarEfeitoLancamento(array $dados, Conta $contaModel): void
    {
        $tipo = $dados['tipo'];
        $contaId = (int)$dados['conta_id'];
        $valor = (float)$dados['valor'];

        if ($tipo === 'receita') {
            $contaModel->incrementarSaldo($contaId, $valor);
        } elseif ($tipo === 'despesa') {
            $contaModel->decrementarSaldo($contaId, $valor);
        } elseif ($tipo === 'transferencia') {
            $contaDestinoId = (int)$dados['conta_destino_id'];
            $contaModel->decrementarSaldo($contaId, $valor);
            $contaModel->incrementarSaldo($contaDestinoId, $valor);
        }
    }
}