<?php

class Pessoa{
    public $nome, $idade;

    function apresentar(){
        echo "<h3>Olá, meu nome é $this->nome e tenho $this->idade anos.</h3>";
    }

}

?>