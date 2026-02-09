<?php

    //es una estructura de datos que permite almacenar multiples valores 
    //arreglos indexados 

    $frutas = array("manzana", "pera", "uva");
    echo $frutas[0];
    echo "<hr>";
    
    echo "<pre>";
    var_dump($frutas);
    echo "</pre>";
    echo "<hr>";

    //sintaxis corta de array 
    $colores = ["rojo", "negro", "blanco"];
    echo "<pre>";
    var_dump($colores);
    echo "</pre>";
    echo "<hr>";

    
    //agregar un elemento al final del arreglo 
    $colores[] = "gris";
    $colores[1] = "azul";
    $colores[10] = "morado";
    var_dump($colores);
?>