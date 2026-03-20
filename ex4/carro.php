<?php

class Carro {
    private $marca;
    private $velocidade;
    public function __construct($marca, $velocidade) {
        $this->marca = $marca;
        $this->velocidade = $velocidade;
    }

    public function acelerar() {
        $this->velocidade += 10;
    }
    public function getVelocidade() {
        return $this->velocidade;
    }

    public function setVelocidade($velocidade) {
        $this->velocidade = $velocidade;
    }
}

?>
