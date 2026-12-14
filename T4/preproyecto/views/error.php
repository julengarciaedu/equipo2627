<?php
// La vista de error NO incluye utils.php a propósito: si lo que ha fallado
// es la carga del modelo o la sesión, esta página tiene que seguir funcionando.

$mensajes = [
    400 => 'Petición incorrecta.',
    403 => 'No tienes permiso para acceder a este recurso.',
    404 => 'El recurso solicitado no existe.',
    405 => 'Método no permitido.',
    500 => 'Error interno del servidor.',
];

$codigo = filter_input(INPUT_GET, 'codigo', FILTER_VALIDATE_INT);
if (!isset($mensajes[$codigo])) {
    $codigo = 500;
}

http_response_code($codigo);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error <?= $codigo ?></title>
    <link rel="stylesheet" href="../resources/css/equipo.css" />
</head>

<body>
    <main>
        <h1>De 🍑 y cuesta abajo</h1>
        <h2>Error <?= $codigo ?></h2>
        <p class="message error"><?= htmlspecialchars($mensajes[$codigo]) ?></p>
        <p><a href="../index.php">Volver al inicio</a></p>
    </main>
</body>

</html>
