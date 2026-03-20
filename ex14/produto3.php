<?php

class Produto3 {
    private $nome, $preco;

    function __construct($nome, $preco){
        $this->nome = $nome;
        $this->preco = $preco;
    }

    function getNome(){
        return $this->nome;
    }

    function getPreco(){
        return $this->preco;
    }

    function setNome($nome){
        $this->nome = $nome;
    }

    function setPreco($preco){
        $this->preco = $preco;
    }
}
?>