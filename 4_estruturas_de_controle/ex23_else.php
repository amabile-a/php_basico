<?php

    // complementar o exercício 22
    // inserir else como mensagem para pessoas menores de idade

    $idade1 = 16;
    $idade2 = 19;
    $idade3 = 18;

    $mensagemMaiorDeIdade = "Essa pessoa é maior de idade! <br>";
    $mensagemMenorDeIdade = "Essa pessoa é menor de idade! <br>";

    if($idade1 >= 18){
        echo $mensagemMaiorDeIdade;
    } else {
        echo $mensagemMenorDeIdade;
    }

    if($idade2 >= 18){
        echo $mensagemMaiorDeIdade;
    } else {
        echo $mensagemMenorDeIdade;
    }

    if($idade3 >= 18){
        echo $mensagemMaiorDeIdade;
    } else {
        echo $mensagemMenorDeIdade;
    }

?>