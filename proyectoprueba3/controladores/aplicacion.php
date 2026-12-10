<?php
session_start();

//Si no ha iniciado sesión lo mando al login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

require '../vistas/aplicacion.php';
