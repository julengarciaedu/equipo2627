<?php

require_once __DIR__ . '/Perfil.php'; //Lo vamos a cambiar cuando usemos Composer

class Usuario {

    public function __construct(
        readonly public int $id,
        public string $nombre,
        public string $email,
        private string $contrasenia,   // Siempre guarda el HASH, nunca la contraseña en claro
        public Perfil $perfil,
        public DateTime $fechanac,
        public bool $cambiopass,
        public bool $baja
    )
    {

    }

    public function comprobarContrasenia(string $contrasenia): bool {
        return password_verify($contrasenia, $this->contrasenia);
    }

    public function cambiarContrasenia(string $nuevacontrasenia): void {
        $this->contrasenia = password_hash($nuevacontrasenia, PASSWORD_DEFAULT);
    }

    // El DAO necesita el hash para poder persistirlo en el fichero
    public function obtenerHashContrasenia(): string {
        return $this->contrasenia;
    }

    public function esAdministrador(): bool {
        return $this->perfil === Perfil::Administrador;
    }

}
