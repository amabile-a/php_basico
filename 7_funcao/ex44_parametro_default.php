<?php

    // criar função chamada defineCorCarro
    // parametro default "vermelho"
    // retornar a cor do carro
    // imprimir com o valor default e também alterando a cor

    function defineCorCarro($corCarro = "Vermelho"){
        echo "A cor do carro é $corCarro <br>";
        return $corCarro;
    }

    defineCorCarro();
    defineCorCarro("Azul");


?>