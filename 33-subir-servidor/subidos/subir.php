<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["archivo"])) {

    $nombre = basename($_FILES["archivo"]["name"]);
    $temporal = $_FILES["archivo"]["tmp_name"];

    // Ruta real del servidor
    $destino = __DIR__ . "/" . $nombre;

    if (move_uploaded_file($temporal, $destino)) {
        echo "Archivo subido con éxito!!";
    } else {
        echo "No se pudo subir el archivo!!";
    }
}
?>
