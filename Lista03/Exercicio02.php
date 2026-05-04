<?php

require "Produto(Exercicio02).php";


$p = new Produto("Arroz", 29.99, 10); 


$p->adicionarEstoque(5);


$p->removerEstoque(3);


$p->exibirStatus();