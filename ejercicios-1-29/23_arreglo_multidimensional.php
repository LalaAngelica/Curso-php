<?php 

    //Arreglo multidimensional
    //es un arreglo que contiene otros arreglos como elementos

    #arreglo bidimensional
    $estudiantes = [
        ["Juan", 25, "Ing"],
        ["Maria", 25, "Medico"]
    ];
    echo $estudiantes[0][0]; // Juan
    echo "<br>";
    echo $estudiantes[1][2]; //Profesion

    //arrego multidimensional asociativo
    $productos = [
        "Laptop" => [
            "marca" => "Hp",
            "precio" => 8000,
            "stock" => 5
        ],
        "Mause" => [
            "marca" => "Logitech",
            "precio" => 500,
            "stock" => 20
        ]
    ];
    echo "<pre>";
    //adquirir el precio de la laptop
    echo $productos["Laptop"]["precio"]; // 8000




?>