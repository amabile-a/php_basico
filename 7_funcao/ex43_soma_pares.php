<?php

    // Crie uma função chamada sumEvenNumbers que recebe um número inteiro positivo como parâmetro.
    // retornar a soma dos números pares de 1 até o número fornecido
    // Utilize uma estrutura de repetição para percorrer os números e uma variável para acumular a soma.
    function sumEvenNumbers($numero) {
        $somaTotal = 0;

        for ($i = 1; $i <= $numero; $i++) {
            if ($i % 2 == 0) {
                $somaTotal = $somaTotal + $i;
            }
        }

        return $somaTotal;
    }

    echo sumEvenNumbers(20);
?>