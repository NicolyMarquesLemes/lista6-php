<?php

include 'lampada.php';

$lampada1 = new Lampada();

echo "Status: " . $lampada1->getStatus() . "<br>";

$lampada1->ligar();
echo "Depois de ligar: " . $lampada1->getStatus() . "<br>";

$lampada1->desligar();
echo "Depois de desligar: " . $lampada1->getStatus();

?>