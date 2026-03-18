<?php

class Aluno {
private $nome, $nota;

function setNome($nome){
    $this->nome = $nome;
}

function setNota($nota){
    $this->nota = $nota;
}

function getNome(){
    return $this->nome;
}

function getNota(){
    return $this->nota;
}

}

?>