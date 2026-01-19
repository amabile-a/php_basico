<?php

    // criar duas variáveis, uma com valor 5 e outra com valor 3
    // testar os operadores de igualdade, diferença, idêntico e não idêntico

    $numero1 = 5;
    $numero2 = 3;

    echo "5 e 3 são iguais? <br>";
    if ($numero1 == $numero2){
        echo "Sim <br>";
    } else {
        echo "Não <br>";
    } // não

    echo "5 e 3 são diferentes? <br>";
    if ($numero1 != $numero2){
        echo "Sim <br>";
    } else {
        echo "Não <br>";
    } // sim

    echo "5 e 3 são idênticos? <br>";
    if ($numero1 === $numero2){
        echo "Sim <br>";
    } else {
        echo "Não <br>";
    } // não

    echo "5 e 3 não são idênticos? <br>";
    if ($numero1 !== $numero2){
        echo "Não, não são idênticos <br>";
    } else {
        echo "São idênticos <br>";
    } // Não, não são idênticos



?>