<?php

    // converter array para string
    // array: ["O", "PHP", "É", "MUITO", "LEGAL"]

    $array = ["O", "PHP", "é", "muito", "legal"];
    $string = implode(" ", $array);

    echo $string;

?>