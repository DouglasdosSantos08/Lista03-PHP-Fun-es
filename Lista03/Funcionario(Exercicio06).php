<?php

class funcionario {

public $nome;
public $cargo;
public $salario;

public function __construct(String $nome, String $cargo, float $salario) {
    $this->nome = $nome;
     $this->cargo = $cargo;
      $this->salario = $salario;
}

public function aumentarSalario($percentual) {

 $aumento = $this->salario * ($percentual / 100);
        $this->salario = $this->salario + $aumento;


}

}