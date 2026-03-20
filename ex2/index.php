<?php

include 'produto.php';

$produto1 = new Produto();
$produto1->setNome("Notebook");
$produto1->setPreco(2500.00);
$produto1->apresentar();

?>