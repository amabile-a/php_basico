<?php

    // criar uma função que recebe array de números
    // criar um novo array apenas com números acima de 7
    function filtrarNumerosAcimaSete($array){

        $novoArray = [];

        for ($i = 0; $i < count($array); $i++){
            if($array[$i] > 7){
                array_push($novoArray, $array[$i]);
            }
        }
        return $novoArray;
    }

    print_r(filtrarNumerosAcimaSete([1, 4, 7,10, 23, 32, 64]));
?>