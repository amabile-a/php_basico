<?php

    // criar um loop até 30
    // o contador deve iniciar no 4
    // fazer incremento de 2 em 2
    // utilizar o break, parando o loop no 24

    $contador = 4;

    while($contador <= 30){
        $contador += 2;
        echo $contador . "<br>";

        if($contador == 24){
            break;
        }
    }

?>