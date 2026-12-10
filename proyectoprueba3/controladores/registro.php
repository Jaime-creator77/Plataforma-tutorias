<?php
session_start();
require_once '../modelos/Usuario.php';

//Si ya ha iniciado sesión no tiene sentido registrarse
if (isset($_SESSION['usuario'])) {
    header('Location: aplicacion.php');
    exit;
}

if (isset($_POST['registrar'])) {
    try {
        //Creo un objeto Usuario y le asigno los datos recibidos, la contraseña se cifra en la clase
        $usuario = new Usuario();
        $usuario->nombre = trim($_POST['nombre']);
        $usuario->apellidos = trim($_POST['apellidos']);
        $usuario->dni = trim($_POST['dni']);
        $usuario->email = trim($_POST['email']);
        $usuario->password = $_POST['password'];
        //Solo acepto los roles permitidos, si llega otro valor lo tomo como alumno
        $rolRecibido = $_POST['rol'] ?? '';
        $usuario->rol = in_array($rolRecibido, ['alumno', 'profesor']) ? $rolRecibido : 'alumno';
        $usuario->descripcion = trim($_POST['descripcion']);

        if ($usuario->existe()) {
            $_SESSION['error'] = "Ya existe un usuario con ese email o DNI";
        } elseif ($usuario->guardar()) {
            $_SESSION['ok'] = "Registro completado, ya puedes iniciar sesión";
            header('Location: login.php');
            exit;
        } else {
            $_SESSION['error'] = "Error al registrar el usuario";
        }
    } catch (PDOException $e) {
        //Si salta por clave única (email o DNI repetidos) el código es 23000
        if ($e->getCode() == 23000) {
            $_SESSION['error'] = "Ya existe un usuario con ese email o DNI";
        } else {
            $_SESSION['error'] = "Error al registrar el usuario";
        }
    }
    header('Location: registro.php');
    exit;
}

require '../vistas/registro.php';
