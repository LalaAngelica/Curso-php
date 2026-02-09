<?php

    //necesitas al menos una interacion segura 
    //y despues una evaluacion usa do while 

    //validacion simple 
    do {
        $respuesta = "no";
        echo "¿Continuar? (si/no) $respuesta";
    } while ($respuesta === "si");

    echo "<hr>";

    //interacion segura 
    $contador = 1;
    do {
        echo "Ejecucion #$contador";
        $contador = $contador + 1; //$contador++;
        echo "<br>";
    }while ($contador <= 3);


?>
