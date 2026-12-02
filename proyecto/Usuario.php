<?php

class Usuario
{
    private $id;
    private $nombre;
    private $apellidos;
    private $dni;
    private $email;
    private $password;
    private $rol;
    private $descripcion;

    public function __get($atributo){
        return $this->$atributo;
    }

    public function __set($atributo,$valor){

        if($atributo == 'password'){
            $this->password = password_hash($valor, PASSWORD_DEFAULT);
        }else{
            $this->$atributo = $valor;
        }

    }
}
