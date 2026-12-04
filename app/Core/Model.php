<?php

namespace App\Core;

use PDO;
use Config\Database;

abstract class Model
{
    protected string $tabela;
    protected PDO $conexao;
    protected array $colunas = [];
    protected array $dados = [];
    protected array $erros = [];

    public function __construct()
    {
        $this->conexao = Database::connect();
    }

    public function criar(array $dados): bool
    {
        $this->dados = $dados;
        
        if (!$this->validar()) {
            return false;
        }

        $colunas = array_keys($dados);
        $placeholders = array_map(fn($c) => ":{$c}", $colunas);
        
        $sql = "INSERT INTO {$this->tabela} (" . implode(', ', $colunas) . ") 
                VALUES (" . implode(', ', $placeholders) . ")";
        
        $stmt = $this->conexao->prepare($sql);
        $resultado = $stmt->execute($dados);
        
        if ($resultado) {
            $this->dados['id'] = (int)$this->conexao->lastInsertId();
        }
        
        return $resultado;
    }

    public function atualizar(int $id, array $dados): bool
    {
        $this->dados = array_merge(['id' => $id], $dados);
        
        if (!$this->validar()) {
            return false;
        }

        $sets = array_map(fn($c) => "{$c} = :{$c}", array_keys($dados));
        
        $sql = "UPDATE {$this->tabela} SET " . implode(', ', $sets) . " WHERE id = :id";
        
        $stmt = $this->conexao->prepare($sql);
        return $stmt->execute($this->dados);
    }

    public function excluir(int $id): bool
    {
        $sql = "DELETE FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->conexao->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function buscarPorId(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->tabela} WHERE id = :id";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute(['id' => $id]);
        $resultado = $stmt->fetch();
        
        return $resultado ?: null;
    }

    public function buscarTodos(array $condicoes = [], string $ordem = '', int $limite = 0, int $offset = 0): array
    {
        $sql = "SELECT * FROM {$this->tabela}";
        $parametros = [];

        if (!empty($condicoes)) {
            $where = [];
            foreach ($condicoes as $coluna => $valor) {
                if (is_array($valor)) {
                    [$operador, $val] = $valor;
                    $where[] = "{$coluna} {$operador} :{$coluna}";
                    $parametros[$coluna] = $val;
                } else {
                    $where[] = "{$coluna} = :{$coluna}";
                    $parametros[$coluna] = $valor;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        if ($ordem) {
            $sql .= " ORDER BY {$ordem}";
        }

        if ($limite > 0) {
            $sql .= " LIMIT {$limite}";
            if ($offset > 0) {
                $sql .= " OFFSET {$offset}";
            }
        }

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($parametros);
        
        return $stmt->fetchAll();
    }

    public function buscarUm(array $condicoes = []): ?array
    {
        $resultados = $this->buscarTodos($condicoes, '', 1);
        return $resultados[0] ?? null;
    }

    public function contar(array $condicoes = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->tabela}";
        $parametros = [];

        if (!empty($condicoes)) {
            $where = [];
            foreach ($condicoes as $coluna => $valor) {
                if (is_array($valor)) {
                    [$operador, $val] = $valor;
                    $where[] = "{$coluna} {$operador} :{$coluna}";
                    $parametros[$coluna] = $val;
                } else {
                    $where[] = "{$coluna} = :{$coluna}";
                    $parametros[$coluna] = $valor;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($parametros);
        $resultado = $stmt->fetch();
        
        return (int)($resultado['total'] ?? 0);
    }

    public function existe(array $condicoes): bool
    {
        return $this->contar($condicoes) > 0;
    }

    public function query(string $sql, array $parametros = []): array
    {
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }

    public function executar(string $sql, array $parametros = []): bool
    {
        $stmt = $this->conexao->prepare($sql);
        return $stmt->execute($parametros);
    }

    public function obterUltimoId(): int
    {
        return (int)$this->conexao->lastInsertId();
    }

    protected function validar(): bool
    {
        $this->erros = [];
        return true;
    }

    public function obterErros(): array
    {
        return $this->erros;
    }

    public function adicionarErro(string $campo, string $mensagem): void
    {
        $this->erros[$campo][] = $mensagem;
    }

    public function temErros(): bool
    {
        return !empty($this->erros);
    }

    public function obterDados(): array
    {
        return $this->dados;
    }

    public function definirDado(string $chave, $valor): self
    {
        $this->dados[$chave] = $valor;
        return $this;
    }

    public function iniciarTransacao(): bool
    {
        return $this->conexao->beginTransaction();
    }

    public function confirmarTransacao(): bool
    {
        return $this->conexao->commit();
    }

    public function reverterTransacao(): bool
    {
        return $this->conexao->rollBack();
    }
}