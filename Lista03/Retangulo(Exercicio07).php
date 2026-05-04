<?php


class retangulo {

public $largura;
public $altura;


public function __construct(float $largura, float $altura) {
    $this->largura = $largura;
    $this-> altura = $altura;

}

public function calcularArea() {

return $this->altura *  $this->largura;

}

public function calcularPerimetro() {
  
return 2 * ($this->largura + $this->altura);

    }

}