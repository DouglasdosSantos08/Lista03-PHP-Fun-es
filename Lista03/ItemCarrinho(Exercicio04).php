<?php

class ItemCarrinho {
    public $nomeProduto;
    public $valorUnitario;
    public $quantidade;

    public function __construct(string $nomeProduto, float $valorUnitario, float $quantidade) {
        $this->nomeProduto = $nomeProduto;
        $this->valorUnitario = $valorUnitario;
        $this->quantidade = $quantidade;
    }

    public function calcularTotalItem() {
       
        $total = $this->valorUnitario * $this->quantidade;
        
        return $total; 
    }
}