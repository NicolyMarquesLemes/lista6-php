<?php

class Carrinho {
    private $produtos = array();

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

    function listarProdutos(){
        foreach($this->produtos as $produto){
            echo "Produto: " . $produto->getNome() . " - Preço: " . $produto->getPreco() . "<br>";
        }
    }
}
?>