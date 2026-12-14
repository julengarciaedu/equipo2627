<?php
require_once __DIR__ . '/../lib/utils.php';

// Vista protegida
$usuario = usuarioEnSesion();
if ($usuario === null) {
    redirigir('index.php');
}
// Si tiene pendiente el cambio de contraseña no puede pasar de ahí
if ($usuario->cambiopass) {
    redirigir('views/cambiarpass.php');
}

$mensaje = flash('mensaje', '');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet" href="../resources/css/equipo.css" />
</head>

<body>
    <main>
        <h1>De 🍑 y cuesta abajo</h1>
        <h2>Bienvenido, <?= e($usuario->nombre) ?></h2>

        <?php if ($mensaje): ?>
            <p class="message success"><?= e($mensaje) ?></p>
        <?php endif; ?>

        <table>
            <tr><th>Email</th><td><?= e($usuario->email) ?></td></tr>
            <tr><th>Perfil</th><td><?= e($usuario->perfil->value) ?></td></tr>
            <tr><th>Fecha de nacimiento</th><td><?= e($usuario->fechanac->format('d/m/Y')) ?></td></tr>
        </table>

        <?php if ($usuario->esAdministrador()): ?>
            <p class="message info">Tienes permisos de administrador.</p>
        <?php endif; ?>

        <p><a href="../controller/logoutcontroller.php">Cerrar sesión</a></p>
    </main>
</body>

</html>
