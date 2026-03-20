<?php

include 'calculadora.php';

$calculadora = new Calculadora();
$calculadora->setA(5);
$calculadora->setB(3);
echo "Soma: " . $calculadora->somar();
?>