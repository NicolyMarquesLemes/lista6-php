<?php

class ContaBancaria {
    private $titular, $saldo, $numeroConta;

    function __construct($titular, $saldo, $numeroConta){
        $this->titular = $titular;
        $this->saldo = $saldo;
        $this->numeroConta = $numeroConta;
    }

    function depositar($valor){
        if ($valor > 0) {
            $this->saldo += $valor;
        } else {
            echo "Valor de depósito inválido<br>";
        }
    }

    function sacar($valor){
        if ($valor > $this->saldo) {
            echo "Erro: saldo insuficiente<br>";
        } else {
            $this->saldo -= $valor;
        }
    }

    function getTitular(){
        return $this->titular;
    }

    function getSaldo(){
        return $this->saldo;
    }

    function getNumeroConta(){
        return $this->numeroConta;
    }

    function setTitular($titular){
        $this->titular = $titular;
    }

    function setSaldo($saldo){
        $this->saldo = $saldo;
    }

    function setNumeroConta($numeroConta){
        $this->numeroConta = $numeroConta;
    }
}
?>