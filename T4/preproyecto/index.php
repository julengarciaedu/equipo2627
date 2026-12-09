<?php
// Procesamiento básico del formulario
$email = '';
$errores = [];
$mensaje = '';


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
            <p class="ok"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="post" action="controller/logincontroller.php" novalidate>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                value="<?= htmlspecialchars($email) ?>"
                placeholder="tucorreo@ejemplo.com" required>
            <?php if (isset($errores['email'])): ?>
                <p class="error"><?= $errores['email'] ?></p>
            <?php endif; ?>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
            <?php if (isset($errores['password'])): ?>
                <p class="error"><?= $errores['password'] ?></p>
            <?php endif; ?>

            <button type="submit">Entrar</button>
            <br><a class="olvido" href="recuperar.php">¿Has olvidado la contraseña?</a>
        </form>
    </main>
</body>

</html>