<?php

class tarefa {

public $descricao;
public $concluida;

public function __construct(String $descricao) {
    $this->descricao = $descricao;
    $this->concluida = false;
    
}

public function marcarComoConcluida() {

if ($concluida = false) {
echo ("Você não concluiu o tema de casa");

}



}


public function exibirStatus() {

        echo
        "\ndescrição: " . $this->descricao;
            "\nconcluida: " . $this->concluida;
         

}

}

