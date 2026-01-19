<?php

    // criar um array de 10 a 20 com for
    // fazer um loop no array e imprimir somente números ímpares

    $array = [];
    $valorInicial = 10;

    for($i = 0; $i < 11; $i++){
        array_push($array, $valorInicial);
        
        if($valorInicial % 2 == 1){
            echo $array[$i]. "<br>";
        }

        $valorInicial++;
    }

?>