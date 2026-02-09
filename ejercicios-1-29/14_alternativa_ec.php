<?php

    /*$edad = 18;
    if($edad >= 18);
        echo "Mayor de edad";
    endif;

    if (condition) : 
        # code...
    else :
        # code...
    endif;

    while ();

    endwhile;

    for ($i = 0; $i < ; $i++):
        # code...
    endfor;

    foreach():

    endforeach;
    */


$edad = 18;

if ($edad >= 18):
    echo "Mayor de edad<br>";
endif;

$i = 0;
while ($i < 3):
    echo "While $i<br>";
    $i++;
endwhile;

for ($i = 0; $i < 3; $i++):
    echo "For $i<br>";
endfor;

$colores = ["rojo", "azul", "verde"];
foreach ($colores as $color):
    echo $color . "<br>";
endforeach;
?>

