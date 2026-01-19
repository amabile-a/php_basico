<?php

    // verificar operações com o &&

    // true              true
    if(15 > 5 && "Lorelai" === "Lorelai"){ 
        echo "Entra no if <br>";
    }

    // true          true
    if("teste" > 5 && 1){ 
        echo "Entra no if <br>";
    }
    
    // false      true
    if(2 == 3 && 5 >= 3){
        echo "Não entra no if <br>";
    }

?>