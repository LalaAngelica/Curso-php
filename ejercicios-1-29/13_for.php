<?php
    //es una estructura de control de bucle 
    //esta tiene un inicio un fun y un incremento 

    for ($i = 1; $i < 10; $i++) {
        echo $i;
    }
    echo "<hr>";

    //tabla de multiplicar la que quieras 
    $numero = 100;
    for ($i = 1; $i < 10; $i++) {
        $tabla = $numero . "x" . $i . " = " . ($numero * $i); //Concatenacion
        echo $tabla . "<br>";
    }

?>