<?php

require "ItemCarrinho(Exercicio04).php";

$c = new ItemCarrinho("Creme de leite \n", 1.59, 5);

echo "Produto: " . $c->nomeProduto . "\n";
echo "Valor Unitário: R$  " . $c->valorUnitario . "\n";
echo "Quantidade: " . $c->quantidade . "\n";


echo "O valor total deste item é: R$ " . $c->calcularTotalItem();