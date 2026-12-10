<?php
//ALUMNO: ver los huecos libres de los profesores
session_start();
require_once '../modelos/Horario.php';
require_once '../modelos/Usuario.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
//Solo los alumnos pueden ver esta página
if ($_SESSION['rol'] !== 'alumno') {
    $_SESSION['error'] = "No tienes permiso para acceder a esa sección";
    header('Location: aplicacion.php');
    exit;
}

//Reservar un hueco
if (isset($_POST['reservar'])) {
    $id = ctype_digit($_POST['id'] ?? '') ? (int)$_POST['id'] : 0;
    $comentario = trim($_POST['comentario'] ?? '');

    if ($comentario === '') {
        $_SESSION['error'] = "Escribe la duda que quieres resolver";
    } else {
        try {
            if (Horario::reservar($id, (int)$_SESSION['id'], $comentario)) {
                $_SESSION['ok'] = "Cita reservada correctamente";
            } else {
                $_SESSION['error'] = "Ese hueco ya no está disponible";
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error al reservar la cita";
        }
    }
    header('Location: huecos.php');
    exit;
}

//Filtro opcional por profesor
$profesorId = (isset($_GET['profesor']) && ctype_digit($_GET['profesor'])) ? (int)$_GET['profesor'] : null;

$porDia = [];
$profesores = [];
try {
    //Agrupo los huecos por día para mostrarlos como un calendario
    foreach (Horario::huecosLibres($profesorId) as $hueco) {
        $porDia[$hueco['fecha']][] = $hueco;
    }
    $profesores = Usuario::listarProfesores();
} catch (PDOException $e) {
    $_SESSION['error'] = "No se han podido cargar los huecos libres";
}

require '../vistas/huecos.php';
