<?php
require_once __DIR__ . '/../lib/utils.php';

// Vista protegida: solo para usuarios logueados que tienen que cambiar la contraseña
$usuario = usuarioEnSesion();
if ($usuario === null) {
    redirigir('index.php');
}
if (!$usuario->cambiopass) {
    redirigir('views/inicio.php');
}

$errores = flash('errores', []);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar contraseña</title>
    <link rel="stylesheet" href="../resources/css/equipo.css" />
</head>

<body>
    <main>
        <h1>De 🍑 y cuesta abajo</h1>
        <h2>Cambiar contraseña</h2>

        <p class="message warning">
            Hola, <?= e($usuario->nombre) ?>. Antes de continuar tienes que establecer una nueva contraseña.
        </p>

        <form method="post" action="../controller/cambiarpasscontroller.php" novalidate>
            <label for="nueva">Nueva contraseña</label>
            <input type="password" id="nueva" name="nueva" required minlength="6">
            <?php if (isset($errores['nueva'])): ?>
                <p class="error"><?= e($errores['nueva']) ?></p>
            <?php endif; ?>

            <label for="repetir">Repite la nueva contraseña</label>
            <input type="password" id="repetir" name="repetir" required minlength="6">
            <?php if (isset($errores['repetir'])): ?>
                <p class="error"><?= e($errores['repetir']) ?></p>
            <?php endif; ?>

            <button type="submit">Cambiar contraseña</button>
            <br><a href="../controller/logoutcontroller.php">Cancelar y salir</a>
        </form>
    </main>
</body>

</html>
