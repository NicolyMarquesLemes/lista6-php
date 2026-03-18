<?php

include 'carro.php';

$carro1 = new Carro("Toyota", 50);
echo "Velocidade antes: " . $carro1->getVelocidade() . "<br>";
$carro1->acelerar();
echo "Velocidade depois: " . $carro1->getVelocidade();

?>