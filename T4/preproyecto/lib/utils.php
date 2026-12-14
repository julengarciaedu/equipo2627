<?php
/**
 * Funciones comunes a controladores y vistas.
 * Se incluye al principio de cada script:  require_once __DIR__ . '/../lib/utils.php';
 */

// La clase Usuario tiene que estar cargada ANTES de session_start(),
// porque guardamos objetos Usuario en la sesión y PHP los reconstruye al arrancarla.
require_once __DIR__ . '/../model/UsuarioDao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carpeta raíz del proyecto (la que contiene index.php)
const RAIZ_PROYECTO = __DIR__ . '/..';

/**
 * Redirige a una ruta relativa a la raíz del proyecto, p. ej. 'views/inicio.php'.
 * Calcula el prefijo según desde dónde se llame (raíz, controller/ o views/).
 */
function redirigir(string $ruta): never {
    $dirScript = realpath(dirname($_SERVER['SCRIPT_FILENAME']));
    $prefijo = ($dirScript === realpath(RAIZ_PROYECTO)) ? '' : '../';
    header('Location: ' . $prefijo . $ruta);
    exit;
}

/** Redirige a la vista de error con el código HTTP correspondiente. */
function irAError(int $codigo): never {
    redirigir('views/error.php?codigo=' . $codigo);
}

/** Lee un dato "flash" de la sesión y lo borra (solo se muestra una vez). */
function flash(string $clave, mixed $porDefecto = null): mixed {
    $valor = $_SESSION[$clave] ?? $porDefecto;
    unset($_SESSION[$clave]);
    return $valor;
}

/** Usuario logueado o null si no hay nadie en la sesión. */
function usuarioEnSesion(): ?Usuario {
    $usuario = $_SESSION['usuario'] ?? null;
    return $usuario instanceof Usuario ? $usuario : null;
}

/** Escapa texto para pintarlo en HTML. */
function e(?string $texto): string {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

// Cualquier excepción no capturada (fichero ausente, JSON roto...) lleva a la vista de error 500
set_exception_handler(function (Throwable $ex): void {
    error_log('Error inesperado: ' . $ex->getMessage() . ' en ' . $ex->getFile() . ':' . $ex->getLine());
    if (!headers_sent()) {
        irAError(500);
    }
    echo 'Se ha producido un error inesperado.';
});
