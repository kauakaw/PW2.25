<?php
    class PrimeiraClasse
    {
        public $a = 1;
        public $b = 2;
        public $c = 3;

        public function mensagem()
        {
            echo 'Exibindo mensagem 2 DS';
        }

        public function mensagem2()
        {
            return 'Exibindo mensagem de retorno 2 DS';
        }

        public function mensagem3($nome)
        {
            return 'Exibindo nome do(a): ' .$nome;
        }
    }

    $obj1 = new PrimeiraClasse();
    $obj1 -> a = 5;

    $obj2 = new PrimeiraClasse();
    $obj2 -> a = 10;

    echo ("Valor de a no obj1 $obj1->a");
    echo ("<br> Valor de a no obj2 $obj2->a <br>");
    $obj1->mensagem();
    //mensagem com retorno
    echo ("<br>" . $obj1->mensagem2());
    //mensagem com retorno aplicando parametro
    echo ("<br>" . $obj1->mensagem3('Kauã'));

?>