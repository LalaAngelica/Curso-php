<?php

    //Que es un arreglo asociativo
    //utilizn claves o (key), estas son personalizadas en un lugar de usar indices 

    $persona = array(
        "nombre" => "Juan",
        "edad" => 25,
        "ciudad" => "CDMX"
    );

    $productos = [
        "nombre"=> "Laptop",
        "precio"=> 10000,
        "marca"=> "Dell"
    ];

    //acceso:
    echo $persona["nombre"];

    //agregar elementos 
    $persona["profesion"] = "Ing";
    echo "<pre>";
    var_dump($persona);
    echo "</pre>";

?>