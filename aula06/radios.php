<?php
    if($_POST){
        include("pag11.php");
        $v1 = $_POST['txtv1'];
        $v2 = $_POST['txtv2'];
        $op = $_POST['op'];

        switch($op){
            case 'Somar':
                $t = $v1 + $v2;
                echo ("<center><h1> $t </center></h1>");
            break;

            case 'Subtrair':
                $t = $v1 - $v2;
                echo ("<center><h1> $t </center></h1>");
            break;

            case 'Multiplicar':
                $t = $v1 * $v2;
                echo ("<center><h1> $t </center></h1>");
            break;

            case 'Multiplicar':
                $t = $v1 * $v2;
                echo ("<center><h1> $t </center></h1>");
            break;

            default:
            echo ("<center> erro </center>");
                break;
        }
       
    }