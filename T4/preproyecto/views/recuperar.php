<?php
require_once __DIR__ . '/../lib/utils.php';

$errores = flash('errores', []);
$email   = flash('email_anterior', '');
$mensaje = flash('mensaje', '');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña</title>
    <link rel="stylesheet" href="../resources/css/equipo.css" />
</head>

<body>
    <main>
        <h1>De 🍑 y cuesta abajo</h1>
        <h2>Recuperar contraseña</h2>

        <?php if ($mensaje): ?>
            <p class="message success"><?= e($mensaje) ?></p>
        <?php endif; ?>

        <form method="post" action="../controller/recuperarcontroller.php" novalidate>
            <p>Escribe tu email y te enviaremos un enlace para restablecer la contraseña.</p>

            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                value="<?= e($email) ?>"
                placeholder="tucorreo@ejemplo.com" required>
            <?php if (isset($errores['email'])): ?>
                <p class="error"><?= e($errores['email']) ?></p>
            <?php endif; ?>

            <button type="submit">Enviar enlace</button>
            <br><a href="../index.php">Volver al inicio de sesión</a>
        </form>
    </main>
</body>

</html>
