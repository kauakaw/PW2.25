<?php
include ("pag08.php");
    $atual=$_POST['anoat'];
    $nasc=$_POST['anonasc'];
    $ida = $atual - $nasc;
    if($ida>=18){
        echo "<b> Você é maior: $ida </b>";
    }
    else{
        echo "<center><b> Você é menor: $ida </b></center>";
    }
?>