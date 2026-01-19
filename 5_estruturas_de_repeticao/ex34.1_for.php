<?php

    // criar array com números de 1 a 10
    // utilizar o loop for para criar esse array
    // dica: utilizar array_push(array, elemento)
    // dica: imprimir usando print_r
    
    $array = [];
    $valorInicial = 1;

    for ($i = 0; $i < 10 ; $i++) {

        array_push($array, $valorInicial);

        echo "Indice: $i, valor: $array[$i] <br>";

        $valorInicial++;
    }

    echo "<br>";
    echo "Usando print_r: <br>";
    print_r($array);

?>