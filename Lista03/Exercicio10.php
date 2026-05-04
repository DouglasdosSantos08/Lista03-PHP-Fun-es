<?php

require ("Musica(exercicio10).php");

$minhaMusica = new Musica("Link Park", "in the end", 200);


echo "Música: " . $minhaMusica->titulo . "\n";
echo "Duração Formatada: " . $minhaMusica->getDuracaoMinutos();