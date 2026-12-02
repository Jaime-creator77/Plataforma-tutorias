<?php
    session_start();

    //Si se no se le ha dado al botón login lo envío a index
    if(!isset($_POST['login'])){
        header('Location: index.php');
        exit;
    }

    try {
        //Me conecto a la BBDD con PDO, los errores se lanzan como excepciones
        $conexion = new PDO('mysql:host=localhost;dbname=proyectointermodular;charset=utf8mb4', 'root', 'Ciclo2GS');
    }catch (PDOException $e){ //si hay problema en la conexion manda error
        $_SESSION['error'] = "<h3 style='color: red'>Error en la conexión con la base de datos</h3>";
        header('Location: index.php');
        exit;
    }

    try {
        //Selecciono todos los usuarios que tengan ese email
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        //Preparo la consulta
        $consulta = $conexion->prepare($sql);

        //Cojo los datos introducidos en el login
        $email = $_POST['email'];
        $password = $_POST['password'];

        //Asocio el email introducido al parámetro de la consulta y la ejecuto
        $consulta->bindParam(':email', $email);
        $consulta->execute();

        //Si no existe ningún usuario con ese email fetch devuelve false
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);

        //si existe un usuario con ese email y la contraseña coincide
        if ($fila && password_verify($password, $fila['password'])) {

            //Guardo en la sesión los datos del usuario: así sé que ha hecho login
            $_SESSION['usuario'] = $fila['nombre'] . " " . $fila['apellidos'];
            $_SESSION['id'] = $fila['id'];
            $_SESSION['email'] = $fila['email'];
            $_SESSION['rol'] = $fila['rol'];
            $_SESSION['descripcion'] = $fila['descripcion'];

            //cierro la consulta y la conexión
            $consulta = null;
            $conexion = null;

            //lo mando directo a aplicacion.php
            header('Location: aplicacion.php');
            exit();

        } else {
            //Si el email o la contraseña son incorrectos mando un mensaje generico
            $_SESSION['error'] = "<h3 style='color: red'>Email o contraseña incorrectos</h3>";
        }

        //cierro la consulta y la conexión
        $consulta = null;
        $conexion = null;
    }catch (PDOException $e){
        //Si la consulta falla también lo aviso
        $_SESSION['error'] = "<h3 style='color: red'>Error en la consulta</h3>";
    }

    //lo mando directo al index si algo falla
    header('Location: index.php');
    exit();

?>
