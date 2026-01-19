<?php

    // criar uma função que recebe array com itens de supermercado
    // retornar esse array em forma de String, separado por vírgula
    function mostrarLista($listaMercado){

        $ultimoItem = end($listaMercado); //armazena o último item da lista

        for ($i = 0; $i < count($listaMercado) - 1; $i++) {
                echo $listaMercado[$i] . ".";
        }
        echo $ultimoItem . "."; // quando termina o for, o último item da lista será mostrado com um ponto
    }

    mostrarLista(["Café", "Açúcar", "Leite", "Pão"]);
    echo "<br>";

?>