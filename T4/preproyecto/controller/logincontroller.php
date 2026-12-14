<?php

require_once __DIR__ . '/../lib/utils.php';

// Este controlador solo atiende el envío del formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irAError(405);
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$errores  = [];

// 1. Validación de los campos
if ($email === '') {
    $errores['email'] = 'El email es obligatorio.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores['email'] = 'El formato del email no es válido.';
}

if ($password === '') {
    $errores['password'] = 'La contraseña es obligatoria.';
}

// 2. Comprobación contra el fichero de usuarios
if (empty($errores)) {
    $usuDao  = new UsuarioDao();
    $usuario = $usuDao->obtenerUsuario($email);

    // Mismo mensaje si no existe o si la contraseña es incorrecta:
    // así no damos pistas de qué emails están registrados, ya sabéis que no me gusta
    // como usuario pero es mucho más correcto como programador
    if ($usuario === false || !$usuario->comprobarContrasenia($password)) {
        $errores['login'] = 'Email o contraseña incorrectos.';
    } elseif ($usuario->baja) {
        $errores['login'] = 'El usuario está dado de baja.';
    }
}

// 3. Si hay errores, vuelta al login con los errores en la sesión
if (!empty($errores)) {
    $_SESSION['errores']        = $errores;
    $_SESSION['email_anterior'] = $email;
    redirigir('index.php');
}

// 4. Login correcto: el usuario entra en la sesión
session_regenerate_id(true);   // evita la fijación de sesión
$_SESSION['usuario'] = $usuario;

// 5. ¿Tiene que cambiar la contraseña?
if ($usuario->cambiopass) {
    redirigir('views/cambiarpass.php');
}

redirigir('views/inicio.php');
