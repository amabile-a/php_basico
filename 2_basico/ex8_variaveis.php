<?php

    // declarar três variáveis com tipos diferentes
    // imprimir essas variáveis
    // colocar if para os preços altos

    $nomeProduto = "Café";
    $valorProduto = 50.99;
    $disponívelNoEstoque = true;

    echo "O produto $nomeProduto, custa: R$ $valorProduto";
    echo "<br>";
    
    if($disponívelNoEstoque == true && $valorProduto > 16){
        echo "Preço alto";
    } elseif ($disponívelNoEstoque == true && $valorProduto <= 16) {
        echo "Está disponível!";
    } else {
        echo "Não está disponível!";
    };

?>