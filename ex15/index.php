<?php

include 'Usuario.php';

$usuario1 = new Usuario("Nicoly", "n320992@gmail.com", "123456");

echo $usuario1->login("n320992@gmail.com", "123456") . "<br>"; 

?>