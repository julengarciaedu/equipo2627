<?php

require_once __DIR__ . '/../lib/utils.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    irAError(405);
}

// Solo puede cambiar la contraseña quien ha hecho login
$usuario = usuarioEnSesion();
if ($usuario === null) {
    redirigir('index.php');
}

$nueva   = $_POST['nueva'] ?? '';
$repetir = $_POST['repetir'] ?? '';
$errores = [];

if ($nueva === '') {
    $errores['nueva'] = 'Escribe la nueva contraseña.';
} elseif (mb_strlen($nueva) < 6) { //strlen cuenta bytes y mb_strlen cuenta caracteres. En UTF-8, la ñ, las tildes o un emoji ocupan más de un byte
    /* 
    si mbstring no está activado, mb_strlen no existe. Al cambiar la contraseña, PHP lanzaría Call to undefined function mb_strlen(), el set_exception_handler lo recogería y acabarías en la vista de error 500.
    Para activarlo (lo recomendable porque Laravel y muchas librerías lo necesitan)en el php.ini quita el ; de extension=mbstring y reinicia Apache.
     */    
    $errores['nueva'] = 'La contraseña debe tener al menos 6 caracteres.';
} elseif ($usuario->comprobarContrasenia($nueva)) {
    $errores['nueva'] = 'La nueva contraseña no puede ser igual a la actual.';
}

if ($repetir === '') {
    $errores['repetir'] = 'Repite la nueva contraseña.';
} elseif (!isset($errores['nueva']) && $nueva !== $repetir) {
    $errores['repetir'] = 'Las contraseñas no coinciden.';
}

if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    redirigir('views/cambiarpass.php');
}

// Cambiamos la contraseña, desactivamos el cambio obligatorio y guardamos en el fichero
$usuario->cambiarContrasenia($nueva);
$usuario->cambiopass = false;

$usuDao = new UsuarioDao();
if (!$usuDao->actualizarUsuario($usuario)) {
    // El usuario de la sesión ya no existe en el fichero
    unset($_SESSION['usuario']);
    irAError(404);
}

$_SESSION['usuario'] = $usuario;
$_SESSION['mensaje'] = 'Contraseña cambiada correctamente.';
redirigir('views/inicio.php');
