<?php

class Calculadora {
  private $a , $b;

    public function getA(){
        return $this->a;
    }

    public function getB(){
        return $this->b;
    }

    public function setA($a){
        $this->a = $a;
    }

    public function setB($b){
        $this->b = $b;
    }

    public function somar(){
        return $this->a + $this->b;
    }
}

?>
