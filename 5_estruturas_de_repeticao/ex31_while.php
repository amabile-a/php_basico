<?php

    // criar um array com pelo menos 10 valores, com tipos diferentes
    // criar um loop while para exibir apenas os valores que são String

    $array = [7, "The walking dead", "Margarida", "Gilmore Girls", 23.6, "Chá", true, 2002, "Anne With an E", 1.60];
    $tamanhoArray = count($array);
    $contador = 0;

    while ($contador <= $tamanhoArray){ // $contador aumenta a repetição
        if(is_string($array[$contador])){ // $contador aumenta a posição
            echo $array[$contador] . "<br>"; 
        }

        $contador++;
    }

?>