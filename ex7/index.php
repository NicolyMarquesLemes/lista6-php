<?php

include 'aluno.php';

$aluno1 = new Aluno();

$aluno1->setNome("João");
$aluno1->setNota(8.5);
$aluno1->setMatricula("12345");

echo "Nome: " . $aluno1->getNome() . "<br>";
echo "Nota: " . $aluno1->getNota() . "<br>";
echo "Matrícula: " . $aluno1->getMatricula() . "<br>";

?>