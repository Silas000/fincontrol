<?php

namespace App\Models;

use App\Core\Model;

class Categoria extends Model
{
    protected string $tabela = 'categorias';
    protected array $colunas = ['nome', 'tipo', 'cor', 'icone', 'ativa'];

    protected function validar(): bool
    {
        $this->erros = [];

        if (empty($this->dados['nome'])) {
            $this->adicionarErro('nome', 'O nome da categoria é obrigatório');
        }

        if (empty($this->dados['tipo'])) {
            $this->adicionarErro('tipo', 'O tipo da categoria é obrigatório');
        }

        if (!in_array($this->dados['tipo'], ['receita', 'despesa'])) {
            $this->adicionarErro('tipo', 'Tipo deve ser receita ou despesa');
        }

        return empty($this->erros);
    }

    public function buscarAtivas(): array
    {
        return $this->buscarTodos(['ativa' => 1], 'tipo, nome');
    }

    public function buscarPorTipo(string $tipo): array
    {
        return $this->buscarTodos(['tipo' => $tipo, 'ativa' => 1], 'nome');
    }

    public function buscarReceitas(): array
    {
        return $this->buscarPorTipo('receita');
    }

    public function buscarDespesas(): array
    {
        return $this->buscarPorTipo('despesa');
    }

    public function obterTotalPorTipo(string $tipo): int
    {
        return $this->contar(['tipo' => $tipo, 'ativa' => 1]);
    }
}