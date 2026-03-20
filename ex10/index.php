<?php

include 'PessoaInformacao.php';

$p1 = new PessoaInformacao("Nicoly", 17, "n320992@gmail.com");

echo "Nome: " . $p1->getNome() . "<br>";
echo "Idade: " . $p1->getIdade() . "<br>";
echo "Email: " . $p1->getEmail() . "<br>";

?>