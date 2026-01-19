<?php

    // converter os dados para int

    $stringParaInt = (int) "testando"; // 0, Se a string não começa com números, o PHP a ignora e assume zero.
    $floatParaInt = (int) 12.9; // 12
    $boolParaInt = (int) true; // 1 é true
    $arrayParaInt = (int) [1 , 2, 3]; // 1, Um array com itens vale 1. Um array vazio [] vale 0

    echo $stringParaInt . "<br>";
    echo $floatParaInt . "<br>";
    echo $boolParaInt . "<br>";
    echo $arrayParaInt . "<br>";

?>