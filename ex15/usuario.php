<?php

class Usuario {
    private $nome, $email, $senha;

    function __construct($nome, $email, $senha){
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
    }

    function setNome($nome){
        $this->nome = $nome;
    }

    function setEmail($email){
        $this->email = $email;
    }

    function setSenha($senha){
        $this->senha = $senha;
    }

    function getNome(){
        return $this->nome;
    }

    function getEmail(){
        return $this->email;
    }

    function getSenha(){
        return $this->senha;
    }

    function login($email, $senha){
        if ($this->email === $email && $this->senha === $senha) {
            return "Acesso permitido ao usuário: " . $this->nome;
        } else {
            return "Acesso negado";
        }
    }
}
?>