<?php

    require_once 'view/components/tabladaw.php';

    $cabecera = ["id", "Nombre", "Email"];
    $datos = [ [1, "Paquita", "paquita@paquitarp.com"],
                [2, "Paquito", "paquito@paquitorp.com"],
                [3, "Pakuelo", "pakuelo@pakuelorp.com"]];
    $titulo = "Alumnos del curso de Jota Aragonesa";
    $nomcontroller = "alumnoscontroller.php";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba componente Tabla</title>
    <link rel="stylesheet" href="resources/css/equipo.css" />
</head>
<body>
    <h1>Componente Tabla 📅</h1>
    <?php
        $objtable = new tabladaw($cabecera,$datos,$titulo,"",$nomcontroller);
        echo $objtable->renderTabla();
    ?>  
</body>
</html>