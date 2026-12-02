<?php
session_start();

//Si ya ha iniciado sesión lo mando a aplicacion.php
if(isset($_SESSION['usuario'])){
    header('Location: aplicacion.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body{
            background-color: navy;
            padding: 100px;
        }

        .login{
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
    <!-- formulario para iniciar sesión que pide el email y la contraseña y se envía a login.php-->
    <div class="login">
        <h1>LOGIN</h1>
        <form action="login.php" method="post">
            <p>Email:</p>
            <input type="email" name="email" placeholder="Email" required><br>
            <p>Contraseña:</p>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <input type="submit" name="login" value="Iniciar Sesión" class="boton">
        </form>
        <br><br>

        <?php
            //Si existe la sesión error la muestro y la elimino para que no se enseñe de nuevo
            if(isset($_SESSION['error'])){
                echo $_SESSION['error'];
                unset($_SESSION['error']);
            }
        ?>

        <!--Pongo un boton para registrarse en caso de que no esté-->
        <p>¿No estás registrado?</p>
        <form action="registro.php" method="post">
            <input type="submit" name="" class="boton" value="Registrarme">
        </form>
    </div>

</body>
</html>