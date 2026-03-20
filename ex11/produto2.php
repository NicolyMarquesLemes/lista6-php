<?php

class Produto2 {
    private $nome, $preco, $categoria;

    function __construct($nome, $preco, $categoria){
        $this->nome = $nome;
        $this->preco = $preco;
        $this->categoria = $categoria;
    }

    function aplicarDesconto($percentual){
        $desconto = $this->preco * ($percentual / 100);
        $this->preco -= $desconto;
    }

    function getNome(){
        return $this->nome;
    }

    function getPreco(){
        return $this->preco;
    }

    function getCategoria(){
        return $this->categoria;
    }

    function setNome($nome){
        $this->nome = $nome;
    }

    function setPreco($preco){
        $this->preco = $preco;
    }

    function setCategoria($categoria){
        $this->categoria = $categoria;
    }
}
?>