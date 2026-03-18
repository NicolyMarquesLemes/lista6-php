<?php

class Lampada {
  public $status;
     function ligar() {
        $this->status = "ligada";
    }

    function desligar() {
        $this->status = "desligada";
    }

     public function getStatus() {
        return $this->status;
    }
}

?>
