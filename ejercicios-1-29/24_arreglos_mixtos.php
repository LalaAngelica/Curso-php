<?php 

    //los arreglos mixtos basicamente tienen indices y llaves 

    $arregloMixto = [
        "curso" => "Php 8",
        0 => "Facultad autodidacta",
        "tipo" => "backend",
        1 => "Programacion Web"
    ];

    echo $arregloMixto["curso"];
    echo "<br>";
    echo $arregloMixto[1];
    

?>