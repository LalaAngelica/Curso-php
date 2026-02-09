<?php

    $persona = [
        "nombre" => "Angelica",
        "edad" => 25,
        "ciudad" => "Mexico",
        "profesion" => "Ingeniera"
    ];

    foreach($persona as $key => $value){
        if (is_int($value)){
            echo "El entero es $value";
        }
    }

?>