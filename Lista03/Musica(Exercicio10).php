<?php

class musica {

public $titulo;
public $artista;
public $duracaoSegundos;


public function __construct(String $titulo, String $artista, float $duracaoSegundos) {
    $this->titulo = $titulo;
    $this->artista = $artista;
    $this->duracaoSegundos = $duracaoSegundos;

}

public function getDuracaoMinutos() {
        $minutos = floor($this->duracaoSegundos / 60);
        $segundosRestantes = $this->duracaoSegundos % 60;


        return $minutos . ":" . str_pad($segundosRestantes, 2, "0", STR_PAD_LEFT);



}
}