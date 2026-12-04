<?php

namespace App\Models;

use App\Core\Model;

class Configuracao extends Model
{
    protected string $tabela = 'configuracoes';
    protected array $colunas = ['chave', 'valor', 'descricao'];

    public function obterValor(string $chave, $padrao = null)
    {
        $config = $this->buscarUm(['chave' => $chave]);
        return $config['valor'] ?? $padrao;
    }

    public function definirValor(string $chave, string $valor, ?string $descricao = null): bool
    {
        $existente = $this->buscarUm(['chave' => $chave]);
        
        if ($existente) {
            return $this->atualizar($existente['id'], [
                'valor' => $valor,
                'descricao' => $descricao ?? $existente['descricao']
            ]);
        }
        
        return $this->criar([
            'chave' => $chave,
            'valor' => $valor,
            'descricao' => $descricao
        ]);
    }

    public function obterTodas(): array
    {
        return $this->buscarTodos([], 'chave');
    }

    public function obterSenhaAdmin(): string
    {
        return $this->obterValor('senha_admin', '');
    }

    public function verificarSenhaAdmin(string $senha): bool
    {
        $hash = $this->obterSenhaAdmin();
        return password_verify($senha, $hash);
    }

    public function alterarSenhaAdmin(string $novaSenha): bool
    {
        $hash = password_hash($novaSenha, PASSWORD_DEFAULT);
        return $this->definirValor('senha_admin', $hash, 'Senha do administrador');
    }

    public function obterNomeSistema(): string
    {
        return $this->obterValor('nome_sistema', 'FinControl');
    }

    public function obterMoeda(): string
    {
        return $this->obterValor('moeda', 'BRL');
    }

    public function obterSimboloMoeda(): string
    {
        return $this->obterValor('simbolo_moeda', 'R$');
    }

    public function obterFormatoData(): string
    {
        return $this->obterValor('formato_data', 'd/m/Y');
    }

    public function obterPrimeiroDiaMes(): int
    {
        return (int)$this->obterValor('primeiro_dia_mes', 1);
    }
}