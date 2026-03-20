<?php

class Lampada {
  private $status;

  public function ligar() {
    $this->status = "ligada";
  }

  public function desligar() {
    $this->status = "desligada";
  }

     public function getStatus() {
        return $this->status;
    }

        public function setStatus($status) {
            $this->status = $status;
        }
}

?>
