<?php

    /* Escreva uma função chamada calcularDesconto que recebe dois parâmetros: o valor de um produto e uma categoria.
    A função deve retornar o valor do produto com o desconto aplicado, de acordo com a categoria.
    Considere as seguintes categorias e seus respectivos descontos:
    "eletrônicos": 10% de desconto.
    "vestuário": 20% de desconto.
    "alimentos": 5% de desconto.
    Outras categorias: nenhum desconto.
    Se a categoria for desconhecida ou não estiver listada acima, o desconto será zero.
    O valor do produto e a categoria serão sempre fornecidos como argumentos da função. */

    function calcularDesconto($valorProduto, $categoria){

        $percentualDesconto = null;

        // if($categoria == "eletrônicos"){
        //     $percentualDesconto = 10;
        // } elseif ($categoria == "vestuário"){
        //     $percentualDesconto = 20;
        // } elseif ($categoria == "alimentos"){
        //     $percentualDesconto = 5;
        // } else {
        //     return "Categoria não cadastrada. O valor do produto é: $valorProduto";
        // }

        switch ($categoria) {
            case "eletrônicos":
                $percentualDesconto = "10";
                break;
            case "vestuário":
                $percentualDesconto = "20";
                break;
            case "alimentos":
                $percentualDesconto = "5";
                break;
            default:
                return "Categoria não cadastrada. O valor do produto é: $valorProduto";
        }
                
        $valorDoDesconto = ($valorProduto * $percentualDesconto) / 100;
        $valorTotal = $valorProduto - $valorDoDesconto;
        return "O valor do produto com desconto é: $valorTotal";
    }

    echo calcularDesconto(500, "eletrônicos") . "<br>";
    echo calcularDesconto(200, "vestuário") . "<br>";
    echo calcularDesconto(1000, "alimentos") . "<br>";
    echo calcularDesconto(50, "maquiagens") . "<br>";

?>