<?php
session_start();

if (isset($_POST['logout'])) {
    //Borro las variables de sesión y destruyo la sesión
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

//Si llega aquí sin pulsar el botón lo devuelvo a la aplicación
header('Location: aplicacion.php');
exit;
