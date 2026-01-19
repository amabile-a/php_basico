<?php

    // criar variáveis com números e Strings
    // criar um if checando se é um número
    // se sim, multiplicar esse número por 2 em outra variável
    // criar outro if para checar se esse novo número é maior que 100
    // se sim, imprimir uma mensagem

    $nome = "Lorelai";
    $curso = "Administração";
    $idade = 32;
    $anoNascimento = 1968;

    if(is_int($nome)){
        $multiplicacao = $nome * 2;
        if($multiplicacao >= 100){
            echo "$multiplicacao é maior ou igual a 100 <br>";
        }
    }

    if(is_int($curso)){
        $multiplicacao = $curso * 2;
        if($multiplicacao >= 100){
            echo "$multiplicacao é maior ou igual a 100 <br>";
        }
    }

    if(is_int($idade)){
        $multiplicacao = $idade * 2;
        if($multiplicacao >= 100){
            echo "$multiplicacao é maior ou igual a 100 <br>";
        }
    }

    if(is_int($anoNascimento)){
        $multiplicacao = $anoNascimento * 2;
        if($multiplicacao >= 100){
            echo "$multiplicacao é maior ou igual a 100 <br>";
        }
    }


    // extra:s usando função

    function verificarSeInt($var1){
        if(is_int($var1)){
            $multiplicacao = $var1 * 2;
            if($multiplicacao >= 100){
                echo "$multiplicacao é maior ou igual a 100 <br>";
            }
        }
    }

    verificarSeInt($nome);
    verificarSeInt($curso);
    verificarSeInt($idade);
    verificarSeInt($anoNascimento);
?>