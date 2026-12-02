<?php
    session_start();

    //Si no ha iniciado sesión lo mando directo al index
    if(!isset($_SESSION['usuario'])){
        header('Location: index.php');
        exit;
    }

    if (isset($_POST['logout'])){
        //Borro todas las variables de sesión
        session_unset();

        //Destruyo la sesión
        session_destroy();

        //Vuelvo al login
        header('Location: index.php');
        exit;
    }

    //Si llega aquí sin pulsar el botón lo devuelvo a la aplicación
    header('Location: aplicacion.php');
    exit;
