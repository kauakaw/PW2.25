<?php 
    include_once ("./exercicio_polimorfismo.php");

    class ChequeE extends Cheque{
        public function calcularJuros()
        {
            return $this->getValor()+(($this->getValor()*10)/100);
        }
    }