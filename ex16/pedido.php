<?php

class Pedido {
    private $cliente;
    private $produtos = array();

    function __construct($cliente){
        $this->cliente = $cliente;
    }

    function adicionarProduto($produto){
        $this->produtos[] = $produto;
    }

    function calcularTotal(){
        $total = 0;
        foreach($this->produtos as $produto){
            $total += $produto->getPreco();
        }
        return $total;
    }

    function resumo(){
        echo "Pedido do cliente: " . $this->cliente->getNome() . "<br>";
        echo "Produtos:<br>";
        foreach($this->produtos as $produto){
            echo "- " . $produto->getNome() . " : R$ " . number_format($produto->getPreco(), 2, ',', '.') . "<br>";
        }
        echo "Total: R$ " . number_format($this->calcularTotal(), 2, ',', '.') . "<br>";
    }
}
?>