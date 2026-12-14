<?php

//Este código no pinta nada en este proyecto, es el que usamos en clase
//para explicar el hash y el verify. Cambiadlo de carpeta porque lo acabaré
//borrando de aquí

$pass1 = "admin123";
//Pruebo el hasheo por defecto
$passhash = password_hash($pass1,PASSWORD_DEFAULT);
echo file_exists("ficherocontrasenias.txt") ? "El fichero existe" : "El fichero no existe";
echo "<br>";
file_put_contents("ficherocontrasenias.txt", $passhash.PHP_EOL, FILE_APPEND);
//Pruebo el BCrypt
$passhash = password_hash($pass1,PASSWORD_BCRYPT, ['cost' => 12, ]);
file_put_contents("ficherocontrasenias.txt", $passhash.PHP_EOL, FILE_APPEND);
//Pruebo el Argon2
$passhash = password_hash($pass1,PASSWORD_ARGON2ID, ['memory_cost' => 65536, 'time_cost' => 4, 'threads' => 3,]);
file_put_contents("ficherocontrasenias.txt", $passhash.PHP_EOL, FILE_APPEND);
//echo "...fichero generado.";

//Ahora vamos a imaginarnos que el passhash es un datos que yo he 
//he recogido de base de datos
echo password_verify("admin123", $passhash) ? "Las contraseñas coinciden" : "Las contraseñas no coinciden";
echo "<br>";
echo password_verify("123", $passhash) ? "Las contraseñas coinciden" : "Las contraseñas no coinciden";
?>