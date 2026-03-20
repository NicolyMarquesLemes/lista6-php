<?php

include 'Produto2.php';

$p1 = new Produto2("Celular", 2000, "Eletrônicos");

$p1->aplicarDesconto(10);

echo "Nome: " . $p1->getNome() . "<br>";
echo "Preço com desconto: " . $p1->getPreco() . "<br>";
echo "Categoria: " . $p1->getCategoria();

?>