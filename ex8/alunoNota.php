<?php

class AlunoNota {
    private $nota, $nome, $curso;

    function setNota($nota){
        $this->nota = $nota;
    }

    function setNome($nome){
        $this->nome = $nome;
    }

    function setCurso($curso){
        $this->curso = $curso;
    }

    function getNota(){
        return $this->nota;
    }

    function getNome(){
        return $this->nome;
    }

    function getCurso(){
        return $this->curso;
    }

    public function verificarAprovacao(){
        if($this->nota >= 7){
            return "Aprovado";
        } else {
            return "Reprovado";
        }   
    }
}