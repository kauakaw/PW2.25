<? php 
    class Receita1{
        //constate é um valor imutável
        const v1=1;
        public $v2;
        
        //static serve para ser acessados sem instaciar a classe 
        public static function Mostrar(){
            echo 'Resultado';
        }
    }

    Receita1::Mostrar();
?>