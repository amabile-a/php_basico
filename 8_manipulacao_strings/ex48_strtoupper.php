<?php

    // transformar a palavra "promoção" em maiúscula
    // na string: "Este item está em promoção"

    $frase = "Este item está em ";
    $palavraDestaque = "promoção";

    $palavraMaiuscula = strtoupper($palavraDestaque);

    echo $frase . $palavraMaiuscula;

?>