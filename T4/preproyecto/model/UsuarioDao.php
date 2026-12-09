<?php

require_once 'Usuario.php'; //Lo vamos a cambiar cuando usemos Compose

class UsuarioDao {
                                 
    //public static function obtenerUsuario(string $email): Usuario|bool{
    public function obtenerUsuario(string $email): Usuario|bool{    

        //a borrar cuando implementemos base de datos
        $emailfake = [['id'=>'1',
                                 'nombre'=>'Julen G',
                                 'email'=> 'julen.garcia.edu@gmail.com',
                                 'contrasenia'=>'123',
                                 'perfil'=>'administrador',
                                 'fechanac'=>'12/03/1980',
                                 'cambiopass'=>'false',
                                 'baja'=>'false'],
                                ['id'=>'2',
                                 'nombre'=>'Garcia J',
                                 'email'=> 'user@miappchunga.com',
                                 'contrasenia'=>'123',
                                 'perfil'=>'usuario',
                                 'fechanac'=>'12/03/2000',
                                 'cambiopass'=>'true',
                                 'baja'=>'false']];    
    
        $indice = array_search($email, array_column($emailfake, 'email'));
        if ($indice === false) {
            return false;
        }
        $fila = $emailfake[$indice];

        return new Usuario(
            (int) $fila['id'],
            $fila['nombre'],
            $fila['email'],
            $fila['contrasenia'],
            Perfil::from($fila['perfil']),
            DateTime::createFromFormat('d/m/Y', $fila['fechanac']),
            filter_var($fila['cambiopass'], FILTER_VALIDATE_BOOLEAN),
            filter_var($fila['baja'], FILTER_VALIDATE_BOOLEAN)
        ); 

    }


}