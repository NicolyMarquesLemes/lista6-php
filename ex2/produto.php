<?php

class Produto {
private $nome;
private $preco;

public function getNome(){
    return $this->nome;
}

public function setNome($nome){
    $this->nome = $nome;
}

public function getPreco(){
    return $this->preco;
}

public function setPreco($preco){
    $this->preco = $preco;
}

public function apresentar(){
    echo "<h4>Produto: $this->nome</h4>";
    echo "<h4>Preço: R$ " . number_format($this->preco, 2, ',', '.') . "</h4>";


}
}

?>
