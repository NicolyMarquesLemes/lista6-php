<?php

include 'Produto.php';

$p1 = new Produto();
$p1->setNome("Notebook"). "<br>";
$p1->setPreco(-100). "<br>"; 
$p1->setPreco(2500). "<br>";
$p1->setEstoque(10). "<br>";

echo "Nome: " . $p1->getNome() . "<br>";
echo "Preço: " . $p1->getPreco() . "<br>";
echo "Estoque: " . $p1->getEstoque() . "<br>";

?>