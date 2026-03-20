<?php

class Aluno2 {
    private $nome, $nota1, $nota2;

    function __construct($nome, $nota1, $nota2){
        $this->nome = $nome;
        $this->nota1 = $nota1;
        $this->nota2 = $nota2;
    }

    function setNome($nome){
        $this->nome = $nome;
    }

    function setNota1($nota1){
        $this->nota1 = $nota1;
    }

    function setNota2($nota2){
        $this->nota2 = $nota2;
    }

    function getNome(){
        return $this->nome;
    }

    function getNota1(){
        return $this->nota1;
    }

    function getNota2(){
        return $this->nota2;
    }

    function media(){
        return ($this->nota1 + $this->nota2) / 2;
    }

    function situacao(){
        $media = $this->media();
        if ($media >= 7) {
            return "Aprovado";
        } else {
            return "Reprovado";
        }
    }
}
?>