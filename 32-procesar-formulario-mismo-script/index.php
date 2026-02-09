<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['nombre'])) {
        $nombre = $_POST['nombre'];
        echo "El nombre es $nombre";
    } else {
        echo "No mandaste nombre!!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Procesar Formularios con el mismo script</h1>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
    Escribe tu nombre
    <br>
    <input type="text" name="nombre">
    <br>
    <button type="submit">Procesar</button>
</form>
</body>
</html>

