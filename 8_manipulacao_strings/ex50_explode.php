<?php

    // converter a string seguinte em array
    // carro - navio - helitcóptero - barco - jangada

    $frase = "carro - navio - helitcóptero - barco - jangada";
    $fraseArray = explode("-", $frase);

    print_r($fraseArray);

    for($i = 0; $i < count($fraseArray); $i++){
        echo "$fraseArray[$i] <br>";
    }

?>