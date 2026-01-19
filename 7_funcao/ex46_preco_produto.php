<?php

    // criar uma função que recebe características de um objeto
    // usando array associativo com nome e preco de produtos
    // retornar apenas os itens que custam mais de R$ 10
    
    function mostrarPrecoProdutosMaiorDez($listaItens){
        $novaListaMaior10 = [];
       foreach ($listaItens as $nomeItem => $valorItem) {
            if($valorItem > 10){
                array_push($novaListaMaior10, $valorItem);
                echo "O produto $nomeItem, custa R$ $valorItem <br>";
            }
        }
        return $novaListaMaior10;
    }

    $novaLista = mostrarPrecoProdutosMaiorDez(["Xícara" => 16, "Cafeteira" => 169, "Prensa Francesa" => 58, "Colher" => 2.20]);

?>