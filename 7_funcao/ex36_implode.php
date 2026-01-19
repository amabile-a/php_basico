<?php

    // utilizar a função implode em um array

    $array = ["Nome", "Idade", "Telefone", "Número"];

    // primeiro argumento: ",". Segundo argumento: array
    $arrayModificado = implode(", ", $array);

    echo $arrayModificado;

?>