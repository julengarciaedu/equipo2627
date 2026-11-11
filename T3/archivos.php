<?php

    //$contenidofich = file_get_contents("ListaLibros.txt");
    //$contenidofich = explode(';', $);
    //$contenidofich = explode(PHP_EOL, $contenidofich);
    //var_dump($contenidofich);

    $texto = "Hola qué tal, bien gracias".PHP_EOL."Y tu qué tal, fatal gracias".PHP_EOL;
    file_put_contents("ArchivoNuevo.txt", $texto);

    $contenidofich = file_get_contents("ArchivoNuevo.txt");
    $contenidofich = explode(PHP_EOL, $contenidofich);
    var_dump($contenidofich);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="equipo.css" />
    <title>Ficheros</title>
</head>
<body>
    <h1>Ficheritos</h1>
    <p>El resultado de leer el fichero es: <?= htmlspecialchars($contenidofich) ?></p>
</body>
</html>

