<?php

require_once '../model/UsuarioDao.php';

$email = '';
$errores = [];
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') {
        $errores['email'] = 'El email es obligatorio.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'El formato del email no es válido.';
    }

    if ($password === '') {
        $errores['password'] = 'La contraseña es obligatoria.';
    }

    if (empty($errores)) {
        // Aquí iría la comprobación real contra la base de datos
        // (p. ej. password_verify($password, $hashGuardado))
        $mensaje = 'Datos recibidos correctamente.';
    }
}

new UsuarioDao()->obtenerUsuario('email');
$usuDao=new UsuarioDao();
$usuDao->obtenerUsuario('email');



