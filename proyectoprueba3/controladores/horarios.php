<?php
//PROFESOR: publicar horarios disponibles y ver/eliminar los suyos
session_start();
require_once '../modelos/Horario.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
//Solo los profesores pueden publicar horarios
if ($_SESSION['rol'] !== 'profesor') {
    $_SESSION['error'] = "No tienes permiso para acceder a esa sección";
    header('Location: aplicacion.php');
    exit;
}

try {
    //Publicar un horario nuevo
    if (isset($_POST['publicar'])) {
        $horario = new Horario();
        $horario->profesor_id = (int)$_SESSION['id'];
        $horario->fecha = trim($_POST['fecha']);
        $horario->hora_inicio = trim($_POST['hora_inicio']);
        $horario->hora_fin = trim($_POST['hora_fin']);

        $error = $horario->validar();
        if ($error !== null) {
            $_SESSION['error'] = $error;
        } elseif ($horario->solapa()) {
            $_SESSION['error'] = "Ese horario se solapa con otro que ya has publicado";
        } elseif ($horario->guardar()) {
            $_SESSION['ok'] = "Horario publicado correctamente";
        } else {
            $_SESSION['error'] = "No se ha podido publicar el horario";
        }
        header('Location: horarios.php');
        exit;
    }

    //Eliminar uno de mis horarios libres
    if (isset($_POST['eliminar'])) {
        $id = ctype_digit($_POST['id'] ?? '') ? (int)$_POST['id'] : 0;
        if (Horario::eliminar($id, (int)$_SESSION['id'])) {
            $_SESSION['ok'] = "Horario eliminado";
        } else {
            $_SESSION['error'] = "No se ha podido eliminar el horario";
        }
        header('Location: horarios.php');
        exit;
    }

    $horarios = Horario::delProfesor((int)$_SESSION['id']);
} catch (PDOException $e) {
    $_SESSION['error'] = "Error con la base de datos";
    $horarios = [];
}

require '../vistas/horarios.php';
