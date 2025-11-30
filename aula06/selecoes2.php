<?php
    if($_POST){
        include("teste07.php");
        $v1 = $_POST['txtgrau'];
        $op = $_POST['operacao'];
        
        $grau=deg2rad($v1);

        switch($op){
            case 's':
                echo ('<center>'. sin($grau) .'</center><br>');
                echo ("<p align='center'><img src='img/seno.png' /></p>");
            break;

            case 'c':
                echo ('<center>'. cos($grau) .'</center><br>');
                echo ("<p align='center'><img src='img/cosseno.png' /></p>");
            break;

            case 't':
                echo ('<center>'. tan($grau) .'</center><br>');
                echo ("<p align='center'><img src='img/tangente.png' /></p>");
            break;

            default:
            echo ("<center> erro </center>");
                break;
        }
       
    }