<?php

class PessoaInformacao {
    private $nome, $idade, $email;

    function __construct($nome, $idade, $email){
        $this->nome = $nome;
        $this->idade = $idade;
        $this->email = $email;
    }

    function getNome(){
        return $this->nome;
    }

    function getIdade(){
        return $this->idade;
    }

    function getEmail(){
        return $this->email;
    }

    function setNome($nome){
        $this->nome = $nome;
    }

    function setIdade($idade){
        $this->idade = $idade;
    }

    function setEmail($email){
        $this->email = $email;
    }
}
?>