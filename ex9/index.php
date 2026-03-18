<?php

include 'produto.php';

$produto1 = new Produto();
$produto1->setPreco(100);
echo "Preço: " . $produto1->getPreco() . "<br>";
$produto1->setPreco(-50);
echo "Preço:" . $produto1->getPreco() . "<br>";

?>