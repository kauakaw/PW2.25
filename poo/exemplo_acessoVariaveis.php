<?php 
    abstract class Receita{
        //constate é um valor imutável
        const v1=1;
        public static $v2=2;
        
        //static serve para ser acessados sem instaciar a classe 
        public static function Mostrar(){
            echo self::v1;
            echo 'Resultado';
            echo self::$v2;
        }
    }

    echo Receita::v1;
    echo Receita::$v2;
    echo Receita::Mostrar();
?>