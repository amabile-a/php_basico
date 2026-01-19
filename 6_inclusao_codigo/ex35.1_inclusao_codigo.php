<?php

    // _once é recomendado para evitar duplicidade de código
    echo "Inclusão com _once <br>";
    include_once "ex35_include.php";
    require_once "ex35_require.php";
    echo "<br>";

    // caso coloque novamente _once, será ignorado
    include_once "ex35_include.php";
    require_once "ex35_require.php";

    // se colocar só include ou require, ele repete o código
    echo "Inclusão comum <br>";
    include "ex35_include.php";
    include "ex35_include.php";
    require "ex35_require.php";
    require "ex35_require.php";
    echo "<br>";




?>