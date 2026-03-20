<?php

class Conta {
private $saldo;

public function getSaldo(){
    return $this->saldo;
}

public function setSaldo($saldo){
    $this->saldo = $saldo;
}

public function verSaldo(){
    echo "<h4>Saldo: R$ " . number_format($this->saldo, 2, ',', '.') . "</h4>";

}
}

?>