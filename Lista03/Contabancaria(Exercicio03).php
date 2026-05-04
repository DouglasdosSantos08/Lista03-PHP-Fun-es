<?php

class ContaBancaria {
    public $titular;
    public $saldo;

    public function __construct(string $titular,float $saldo) {
        $this->titular = $titular;
        $this->saldo = $saldo;
    }


    public function depositar(int $valor) {
        if ($valor > 0) {
            $this->saldo += $valor;
            echo "Depósito de R$ $valor realizado com sucesso!\n";
        } else {
            echo "Erro: O valor do depósito deve ser maior que zero.\n";
        }
    }

    public function sacar(int $valor) {
        if ($valor <= 0) {
            echo "Erro: O valor do saque deve ser positivo.\n";
        } elseif ($valor > $this->saldo) {
            echo "Erro: Saldo insuficiente. Saldo atual: R$ {$this->saldo}\n";
        } else {
            $this->saldo -= $valor;
            echo "Saque de R$ $valor realizado! Novo saldo: R$ {$this->saldo}\n";
        }
    }
}

