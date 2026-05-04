<?php

require "Retangulo(Exercicio07).php";


$r = new Retangulo(2.5, 2.5);

echo "--- Dados do Retângulo ---\n";
echo "Largura: " . $r->largura . " m\n";
echo "Altura:  " . $r->altura . " m\n";

echo "--------------------------\n";

echo "Área Total:  " . $r->calcularArea() . " m²\n"; 
echo "Perímetro:   " . $r->calcularPerimetro() . " m\n"; 

