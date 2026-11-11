<?php
declare(strict_types=1);

// Configuración de desarrollo. En producción: display_errors=0 y log_errors=1.
date_default_timezone_set('Europe/Madrid');
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../logs/php-error.log');

const NOMBRE_CAFETERIA = 'La Taza Tazón';
