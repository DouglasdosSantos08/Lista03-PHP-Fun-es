<?php

require "Funcionario(Exercicio06).php";

$f = new funcionario("Matheus", "Atendente de loja", 2000);

echo "Nome: " . $f->nome . "\n";
echo "Cargo: " . $f->cargo . "\n";
echo "Salário: " . $f->salario . "\n";

$f->aumentarSalario(10); 

echo "Salário com Aumento: " . $f->salario . "\n";