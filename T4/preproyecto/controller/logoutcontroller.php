<?php

require_once __DIR__ . '/../lib/utils.php';

$_SESSION = [];
session_destroy();

redirigir('index.php');
