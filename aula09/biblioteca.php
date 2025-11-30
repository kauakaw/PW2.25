<?php
    function dobro($v){
        return $v*2;
    }

    function parImpar($v){
        if($v%2==0){
            echo "O valor".$v."é par";
        }else{
            echo "O valor".$v."é impar";
        }
    }
?>