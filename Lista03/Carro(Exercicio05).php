<?php

class Carro {
    public $marca;
    public $modelo;
    public $ligado;

    public function __construct(string $marca, string $modelo) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ligado = false;
    }

    public function ligar() {
        $this->ligado = true;
    }

    public function desligar() {
        $this->ligado = false;
    }

    public function status() {
     
        if ($this->ligado == true) {
            return "Pronto para rodar";
        } else {
            return "Desligado";
        }
    }
}

