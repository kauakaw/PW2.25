<?php 
    include_once ("./exercicio_103.1.php");

    class poupanca extends investimento{
        public function calcularInvest()
        {
            return number_format((pow(1.007, $this->getMeses())*$this->getValorInvest()),2);
        }
    }

    class fundo extends investimento{
        public function calcularInvest()
        {
            return number_format((pow(1.0075, $this->getMeses())*$this->getValorInvest()),2);
        }
    }
?>