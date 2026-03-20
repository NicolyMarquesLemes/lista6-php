<?php

include 'Aluno2.php';

$aluno1 = new Aluno2("Maria", 8, 6.5);

echo "Nome: " . $aluno1->getNome() . "<br>";
echo "Nota 1: " . $aluno1->getNota1() . "<br>";
echo "Nota 2: " . $aluno1->getNota2() . "<br>";
echo "Média: " . $aluno1->media() . "<br>";
echo "Situação: " . $aluno1->situacao();

?>