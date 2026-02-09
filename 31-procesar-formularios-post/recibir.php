<?php 

    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        echo"Procesado con exito!!";
    }else{
        echo "El formulario no se proceso!!";
    }