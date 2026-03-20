<?php

class Produto{
    private $preco, $nome, $estoque;

    public function setNome($nome){
        $this->nome = $nome;
    }   

        public function getNome(){
            return $this->nome;
        }

        public function setEstoque($estoque){
            if ($estoque < 0) {
                echo "Erro: estoque não pode ser negativo!". "<br>";
            } else {
                $this->estoque = $estoque;
            }
        }

        public function getEstoque(){
            return $this->estoque;
        }

    public function setPreco($preco){
         if ($preco < 0) {
            echo "Erro: preço não pode ser negativo!". "<br>";
        } else {
            $this->preco = $preco;
        }
    }

     public function getPreco() {
        return $this->preco;

     }

}

?>