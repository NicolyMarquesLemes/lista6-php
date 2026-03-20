<?php

include 'alunoNota.php';

$aluno1 = new AlunoNota();

$aluno1->setNome("João");
$aluno1->setNota(8.5);
$aluno1->setCurso("Informática");

echo "Nome: " . $aluno1->getNome() . "<br>";
echo "Nota: " . $aluno1->getNota() . "<br>";
echo "Curso: " . $aluno1->getCurso() . "<br>";
echo "Situação: " . $aluno1->verificarAprovacao();

?>