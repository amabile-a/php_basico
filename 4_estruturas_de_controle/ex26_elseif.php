<?php

    // criar uma variável que guarde a velocidade de um carro
    // criar estrutura if que imprime mensagens com limite de velocidade

    $velCarro = 100;
    $velMaxima = 60;

    if($velCarro < $velMaxima){
        echo "Você está dentro do limite de velocidade permitido!";
    } elseif ($velCarro == $velMaxima) {
        echo "Você está no limite da velocidade, cuidado!";
    } else {
        echo "Você ultrapassou o limite de velocidade, será multado!";
    }

?>