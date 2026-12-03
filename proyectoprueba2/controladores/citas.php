<?php
//ALUMNO: ver y cancelar mis citas
session_start();
require_once '../modelos/Horario.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
//Solo los alumnos tienen citas
if ($_SESSION['rol'] !== 'alumno') {
    $_SESSION['error'] = "No tienes permiso para acceder a esa sección";
    header('Location: aplicacion.php');
    exit;
}

try {
    //Cancelar una cita
    if (isset($_POST['cancelar'])) {
        $id = ctype_digit($_POST['id'] ?? '') ? (int)$_POST['id'] : 0;
        if (Horario::cancelar($id, (int)$_SESSION['id'])) {
            $_SESSION['ok'] = "Cita cancelada, el hueco vuelve a estar libre";
        } else {
            $_SESSION['error'] = "No se ha podido cancelar la cita";
        }
        header('Location: citas.php');
        exit;
    }

    $citas = Horario::citasDelAlumno((int)$_SESSION['id']);
} catch (PDOException $e) {
    $_SESSION['error'] = "Error con la base de datos";
    $citas = [];
}

require '../vistas/citas.php';
