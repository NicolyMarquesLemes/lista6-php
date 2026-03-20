<?php

include 'ContaBancaria.php';

$c1 = new ContaBancaria("João", 1000, "12345");

$c1->depositar(500);
$c1->sacar(200);
$c1->sacar(2000); 

echo "Titular: " . $c1->getTitular() . "<br>";
echo "Saldo: " . $c1->getSaldo() . "<br>";
echo "Conta: " . $c1->getNumeroConta();

?>