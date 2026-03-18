<?php

class Produto {
public $nome;
public $preco;

function apresentar(){
    echo "<h4>Produto: $this->nome</h4>";
    echo "<h4>Preço: R$ " . number_format($this->preco, 2, ',', '.') . "</h4>";


}
}

?>
