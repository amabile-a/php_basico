<?php

    // criar um array com valores inteiros de 10 a 100, com incremento de 10
    // aplicar um loop no array
    // quando entrar os valores 30 e 40, pular para a próxima execução

    $array = [10, 20, 30, 40, 50, 60, 70, 80, 90, 100];

    $tamanhoArray = count($array);
    $contador = 0;

    while ($contador < $tamanhoArray){
        
        if($array[$contador] == 30 || $array[$contador] == 40){
            $contador++;
            continue;
        }

        echo $array[$contador] . "<br>";
        $contador++;
    }

?>