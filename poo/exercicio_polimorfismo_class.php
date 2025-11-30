<?php 
    include_once ("./exercicio_polimorfismo.php");

    class ChequeC extends Cheque{
        public function calcularJuros()
        {
            return $this->getValor()+(($this->getValor()*25)/100);
        }
    }