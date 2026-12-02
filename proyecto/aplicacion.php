<?php
    session_start();

    //Si no ha iniciado sesión lo mando al login
    if(!isset($_SESSION['usuario'])){
        header('Location: index.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicación</title>
    <style>
        body{
            background-color: navy;
            padding: 100px;
        }

        .contenido{
            background-color: white;
            width: 30%;
            margin: auto;
            padding: 50px;
            border-radius: 30px;
        }

        .boton{
            background-color: yellow;
            color: navy;
            border: none;
            width: 140px;
            height: 30px;
            border-radius: 30px;
        }

        .boton:hover{
            background-color: navy;
            color: yellow;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="contenido">
        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>
        <p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
        <p>Rol: <?php echo htmlspecialchars($_SESSION['rol']); ?></p>
        <p>Curso: <?php echo htmlspecialchars($_SESSION['descripcion']); ?></p>
        <br>
        <form action="logout.php" method="post">
            <input type="submit" name="logout" value="Cerrar Sesión" class="boton">
        </form>
    </div>
</body>
</html>
