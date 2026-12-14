<?php

require_once __DIR__ . '/Usuario.php'; //Lo vamos a cambiar cuando usemos Composer

/**
 * Acceso a los usuarios guardados en un fichero JSON.
 * Cuando implementemos base de datos solo habrá que cambiar esta clase:
 * los controladores siguen llamando a los mismos métodos.
 */
class UsuarioDao {

    private string $fichero;

    public function __construct(?string $fichero = null) {
        $this->fichero = $fichero ?? __DIR__ . '/../data/usuarios.json';
    }

    public function obtenerUsuario(string $email): Usuario|false {
        $filas = $this->leerFichero();

        $indice = array_search($email, array_column($filas, 'email'));
        if ($indice === false) {
            return false;
        }

        return $this->filaAUsuario($filas[$indice]);
    }

    public function existeEmail(string $email): bool {
        return $this->obtenerUsuario($email) !== false;
    }

    /**
     * Guarda en el fichero la contraseña y el indicador de cambio de contraseña
     * del usuario recibido. Devuelve false si el usuario ya no está en el fichero.
     */
    public function actualizarUsuario(Usuario $usuario): bool {
        $filas = $this->leerFichero();

        $indice = array_search($usuario->id, array_column($filas, 'id'));
        if ($indice === false) {
            return false;
        }

        $filas[$indice]['contrasenia'] = $usuario->obtenerHashContrasenia();
        $filas[$indice]['cambiopass']  = $usuario->cambiopass;

        $this->escribirFichero($filas);
        return true;
    }

    // ---------- Métodos privados de acceso al fichero ----------

    private function leerFichero(): array {
        if (!is_readable($this->fichero)) {
            throw new RuntimeException("No se puede leer el fichero de usuarios: {$this->fichero}");
        }

        $contenido = file_get_contents($this->fichero);
        // JSON_THROW_ON_ERROR: si el JSON está mal formado lanza JsonException
        $filas = json_decode($contenido, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($filas)) {
            throw new RuntimeException('El fichero de usuarios no contiene una lista.');
        }
        return $filas;
    }

    private function escribirFichero(array $filas): void {
        $json = json_encode(
            $filas,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        // LOCK_EX evita que dos peticiones escriban a la vez
        if (file_put_contents($this->fichero, $json . PHP_EOL, LOCK_EX) === false) {
            throw new RuntimeException("No se puede escribir el fichero de usuarios: {$this->fichero}");
        }
    }

    private function filaAUsuario(array $fila): Usuario {
        $fechanac = DateTime::createFromFormat('d/m/Y', $fila['fechanac']);
        if ($fechanac === false) {
            throw new RuntimeException("Fecha de nacimiento no válida para {$fila['email']}");
        }

        return new Usuario(
            (int) $fila['id'],
            $fila['nombre'],
            $fila['email'],
            $fila['contrasenia'],
            Perfil::from($fila['perfil']),
            $fechanac,
            filter_var($fila['cambiopass'], FILTER_VALIDATE_BOOLEAN),
            filter_var($fila['baja'], FILTER_VALIDATE_BOOLEAN)
        );
    }

}
