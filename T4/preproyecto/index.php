<?php
require_once __DIR__ . '/lib/utils.php';

// Si ya hay alguien logueado no tiene sentido volver a pedir el login
$usuario = usuarioEnSesion();
if ($usuario !== null) {
    redirigir($usuario->cambiopass ? 'views/cambiarpass.php' : 'views/inicio.php');
}

// Datos que deja el controlador en la sesión (se borran al leerlos)
$errores = flash('errores', []);
$email   = flash('email_anterior', '');
$mensaje = flash('mensaje', '');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="resources/css/equipo.css" />
</head>

<body>
    <main class="login">
        <h1>De 🍑 y cuesta abajo</h1>
        <h2>Iniciar sesión</h2>

        <?php if ($mensaje): ?>
            <p class="message success"><?= e($mensaje) ?></p>
        <?php endif; ?>

        <?php if (isset($errores['login'])): ?>
            <p class="message error"><?= e($errores['login']) ?></p>
        <?php endif; ?>

        <form method="post" action="controller/logincontroller.php" novalidate>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                value="<?= e($email) ?>"
                placeholder="tucorreo@ejemplo.com" required>
            <?php if (isset($errores['email'])): ?>
                <p class="error"><?= e($errores['email']) ?></p>
            <?php endif; ?>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            <?php if (isset($errores['password'])): ?>
                <p class="error"><?= e($errores['password']) ?></p>
            <?php endif; ?>

            <button type="submit">Entrar</button>
            <br><a class="olvido" href="views/recuperar.php">¿Has olvidado la contraseña?</a>
        </form>
    </main>
</body>

</html>
