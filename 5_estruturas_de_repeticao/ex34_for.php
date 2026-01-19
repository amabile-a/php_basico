<?php

    // criar array com números de 1 a 20
    // criar um loop for, imprimindo só os números pares
    
    $array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
    $tamanhoArray = count($array);

    for ($i = 0; $i < $tamanhoArray; $i++) {
        if($array[$i] %2 == 0){

            echo "O número: $array[$i], é par <br>";
        }
    }

?>