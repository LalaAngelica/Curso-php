<?php
    //while 
    //es una estructura de control de repetición
    //se ejecuta mientras la condición sea verdadera

    //como hacer un bucle infinito
    //while(true){
    //    echo "Holii";
    //}

    //contar numeros 
    $numero = 1;
    while ($numero <= 3) {
        echo "el numero es $numero";
        echo "<p>";
        $numero = $numero + 1; 

    }

    //repetir un mensaje con while 
    $veces = 0;
    while($veces < 4){
        echo "$veces . - Hola que tal";
        echo "<br>";
        $veces++;
    }

?>