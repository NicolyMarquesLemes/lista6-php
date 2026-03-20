<?php

class Aluno {
    private $nome, $nota, $matricula;

    function setNome($nome){
        $this->nome = $nome;
    }

    function setNota($nota){
        $this->nota = $nota;
    }

    function setMatricula($matricula){
        $this->matricula = $matricula;
    }

    function getNome(){
        return $this->nome;
    }

    function getNota(){
        return $this->nota;
    }

    function getMatricula(){
        return $this->matricula;
    }
}