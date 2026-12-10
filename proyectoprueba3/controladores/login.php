<?php
session_start();
require_once '../modelos/Usuario.php';

//Si ya ha iniciado sesión lo mando a la aplicación
if (isset($_SESSION['usuario'])) {
    header('Location: aplicacion.php');
    exit;
}

//Si se ha enviado el formulario compruebo las credenciales
if (isset($_POST['login'])) {
    try {
        $usuario = Usuario::autenticar(trim($_POST['email']), $_POST['password']);

        if ($usuario !== null) {
            //Guardo en la sesión los datos del usuario: así sé que ha hecho login
            session_regenerate_id(true);
            $_SESSION['usuario'] = $usuario->nombre . " " . $usuario->apellidos;
            $_SESSION['id'] = $usuario->id;
            $_SESSION['email'] = $usuario->email;
            $_SESSION['rol'] = $usuario->rol;
            $_SESSION['descripcion'] = $usuario->descripcion;

            header('Location: aplicacion.php');
            exit;
        }
        //Mensaje genérico para no decir si falla el email o la contraseña
        $_SESSION['error'] = "Email o contraseña incorrectos";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error en la conexión con la base de datos";
    }
    header('Location: login.php');
    exit;
}

require '../vistas/login.php';
