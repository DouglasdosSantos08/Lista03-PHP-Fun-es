<?php

class Produto {
    // Atributos
    public string $nome;
    public float $preco;
    public int $quantidadeEmEstoque;


    public function __construct(string $nome, float $preco, int $quantidadeInicial) {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->quantidadeEmEstoque = $quantidadeInicial;
    }

  
    public function adicionarEstoque(int $unidades): void {
        if ($unidades > 0) {
            $this->quantidadeEmEstoque += $unidades;
            echo "Adicionado: $unidades unidades de {$this->nome}.\n";
        }
    }


    public function removerEstoque(int $unidades): void {
        if ($unidades <= 0) {
            echo "Erro: A quantidade a ser removida deve ser maior que zero.\n";
            return;
        }

        if ($unidades > $this->quantidadeEmEstoque) {
            echo "Erro: Estoque insuficiente para remover $unidades unidades de {$this->nome}.\n";
            echo "Estoque atual: {$this->quantidadeEmEstoque}.\n";
        } else {
            $this->quantidadeEmEstoque -= $unidades;
            echo "Removido: $unidades unidades de {$this->nome}.\n";
        }
    }

    public function exibirStatus(): void {
        echo "---------------------------\n";
        echo "Produto: {$this->nome}\n";
        echo "Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
        echo "Estoque Atual: {$this->quantidadeEmEstoque}\n";
        echo "---------------------------\n";
    }
}