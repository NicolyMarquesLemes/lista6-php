<?php

class AlunoNota {
public $nota;

public function verificarAprovacao(){
    if($this->nota >= 7){
        echo "O aluno está aprovado";
    } else {
        echo "O aluno está reprovado";
    }   
}

}

?>