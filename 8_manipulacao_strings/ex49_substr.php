<?php

    // imprimir apenas a palavra "queijo" da frase:
    // "Cade meu queijo? Ele estava aqui em cima"

    $frase = "Cade meu queijo? Ele estava aqui em cima";
    $palavraDestaque = substr($frase, 9, 6);

    echo $frase . "<br>";
    echo $palavraDestaque;
    
?>