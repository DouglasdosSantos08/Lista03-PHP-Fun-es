<?php

require ("Carro(Exercicio05).php");

$c = new Carro ("Honda", "Civic");

$c->ligar(); 

echo "Marca: " . $c->marca . "\n";
echo "Modelo: " . $c->modelo . "\n";
echo "Ligado: " . $c->ligado . "\n";
echo "Status: " . $c->status() . "\n"; 