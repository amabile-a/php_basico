<?php

    // percorrer a String: "O rato roeu a roupa do rei de Roma"
    // imprimir a quantidade de letras "a"
    function contarLetraA($texto){
        $quantidadeA = 0;
        for ($i = 0; $i < strlen($texto);$i++){
            if($texto[$i] === "a"){
                $quantidadeA++;
            }
        }
        return $quantidadeA;;
    }

    echo contarLetraA("O rato roeu a roupa do rei de Roma");

?>