<?php

require_once __DIR__ . '/../lib/utils.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irAError(405);
}

$email = trim($_POST['email'] ?? '');

if ($email === '') {
    $_SESSION['errores'] = ['email' => 'El email es obligatorio.'];
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['errores'] = ['email' => 'El formato del email no es válido.'];
} else {
    $usuDao = new UsuarioDao();
    if ($usuDao->existeEmail($email)) {
        // MOCK: aquí se generaría un token y se enviaría el enlace por correo
        $_SESSION['mensaje'] = "Se ha enviado un mail a $email con un enlace para restablecer la contraseña.";
    } else {
        $_SESSION['errores'] = ['email' => 'El mail no existe.'];
    }
}

$_SESSION['email_anterior'] = $email;
redirigir('views/recuperar.php');
