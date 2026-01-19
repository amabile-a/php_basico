<?php

    // criar uma função que verifica se o número é par ou ímpar
    // imprimir mensagem nos dois casos

    function parOuImpar($numero){

        if($numero % 2 == 0){
            echo "O número $numero é par <br>";
        } else {
            echo "O número $numero é ímpar <br>";
        }
    }

    parOuImpar(4);
    parOuImpar(23);
    parOuImpar(25);

?>