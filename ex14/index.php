<?php

include 'Produto3.php';
include 'Carrinho.php';

$p1 = new Produto3("Notebook", 2500);
$p2 = new Produto3("Mouse", 100);
$p3 = new Produto3("Teclado", 200);

$carrinho = new Carrinho();

$carrinho->adicionarProduto($p1);
$carrinho->adicionarProduto($p2);
$carrinho->adicionarProduto($p3);

$carrinho->listarProdutos();

echo "<br>Total do carrinho: " . $carrinho->calcularTotal();

?>