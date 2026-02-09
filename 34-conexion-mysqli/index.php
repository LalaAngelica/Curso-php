<?php

    // Conexión a la base de datos
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "curso";
    $conexion = mysqli_connect($servidor,$usuario,$password,$bd);

    $nombre = "Angelica";
    $email = "angelica29@gmail.com";

    $sql = "INSERT INTO t_usuarios (nombre, email)
             VALUES ('$nombre', '$email')";

    if(mysqli_query($conexion, $sql)){
        echo "usuario agregado con exito!!";
    } else {
        echo "El usuario no se agrego ): . mysqli_error($conexion)";
    }

    mysqli_close($conexion);