<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resumo do Pedido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="pedido"></div>

<?php

include 'Produto4.php';
include 'Cliente.php';
include 'Pedido.php';

$cliente1 = new Cliente("Maria Silva");

$p1 = new Produto4("Notebook", 2500);
$p2 = new Produto4("Mouse", 150);
$p3 = new Produto4("Teclado", 200);

$pedido1 = new Pedido($cliente1);

$pedido1->adicionarProduto($p1);
$pedido1->adicionarProduto($p2);
$pedido1->adicionarProduto($p3);

$pedido1->resumo();

?>
    
</body>