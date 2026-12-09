<?php

require_once 'Perfil.php'; //Lo vamos a cambiar cuando usemos Compose

class Usuario {

    public function __construct(
        readonly public int $id, 
        public string $nombre,
        public string $email,
        private string $contrasenia,
        public Perfil $perfil,
        public DateTime $fechanac,
        public bool $cambiopass,
        public bool $baja
    )
    {
        
    }

    public function comprobarContrasenia (string $contrasenia): bool {
        return password_verify($contrasenia, $this->contrasenia);
    }

    public function cambiarContrasenia (string $nuevacontrasenia): void {
        $this->contrasenia = password_hash($nuevacontrasenia,PASSWORD_DEFAULT);
    }

    public function esAdministrador(): bool {
        return $this->perfil === Perfil::Administrador;
    }

}