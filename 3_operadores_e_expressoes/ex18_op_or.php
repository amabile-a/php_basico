<?php

    // verificar operações com || 

    // false         true
    if(12 < 5 || "Rory" === "Rory"){ 
        echo "Entra no if, pois a segunda expressão é verdadeira <br>";
    }

    // false    true
    if(1 > 5 || 1){ // 
        echo "Entra no if, pois a segunda expressão é verdadeira <br>";
    }
    
    //  false           true
    if(20 === "20" || 51 >= 31){
        echo "Entra no if, pois a segunda expressão é verdadeira <br>";
    }

?>