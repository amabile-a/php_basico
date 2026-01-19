<?php

    // criar variáveis com diferentes tipos de dados
    // checar se essas variáveis são do tipo int
    // imprimir mensagens nos dois casos

    $nome = "Amabile";
    $idade = 23;
    $altura = 1.60;

    $mensagemInt = ": é do tipo Int. <br>";
    $mensagemNãoInt = ": não é do tipo Int. <br>";

    if(is_int($nome)){
        echo "$nome $mensagemInt";
    } else {
        echo "$nome $mensagemNãoInt";
    }
    
    if(is_int($idade)){
        echo "$idade $mensagemInt";
    } else {
        echo "$idade $mensagemNãoInt";
    }

    if(is_int($altura)){
        echo "$altura $mensagemInt";
    } else {
        echo "$altura $mensagemNãoInt";
    }


?>