<?php

class Termostato {

    private float $temperatura;

    public function __construct(float $temperaturaInicial) {
      
        if ($temperaturaInicial < 15) {
            $this->temperatura = 15;
        } elseif ($temperaturaInicial > 30) {
            $this->temperatura = 30;
        } else {
            $this->temperatura = $temperaturaInicial;
        }
    }

    public function aumentar(): void {
        if ($this->temperatura < 30) {
            $this->temperatura++;
            echo "Temperatura aumentada para: {$this->temperatura}°C\n";
        } else {
            echo "Ação bloqueada: A temperatura já está no máximo (30°C)!\n";
        }
    }

    public function diminuir(): void {
        if ($this->temperatura > 15) {
            $this->temperatura--;
            echo "Temperatura diminuída para: {$this->temperatura}°C\n";
        } else {
            echo "Ação bloqueada: A temperatura já está no mínimo (15°C)!\n";
        }
    }

    public function getTemperatura(): float {
        return $this->temperatura;
    }
}

