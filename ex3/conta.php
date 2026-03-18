<?php

class Conta {
public $saldo;

function verSaldo(){
    echo "<h4>Saldo: R$ " . number_format($this->saldo, 2, ',', '.') . "</h4>";

}
}

?>