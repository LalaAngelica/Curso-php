<?php

    //print(true && true);  true (Solo imprime el resultado) 
    var_dump(true && true); //true
    echo "<hr>";
    var_dump(true && false); //false
    echo "<br>";
    var_dump(false && false); //false
    echo "<br>";
    var_dump(false && true); // false 
    echo "<br>";
    //operador logico or 
    var_dump(true || true); //true
    echo "<br>";
    var_dump(true || false); //true
    echo "<br>";
    var_dump(false || true); //true
    echo "<br>";
    var_dump(false || false); //false
    echo "<hr>";
    //operador xor     
    var_dump(true || true); //false
    echo "<br>";
    var_dump(true || false); //true
    echo "<br>";
    var_dump(false || true); //true
    echo "<br>";
    var_dump(false || false); //false
    echo "<hr>";
    //operador not o negacion
    var_dump(!true); //false
    echo "<br>";
    var_dump(!false); //true


    

?>
