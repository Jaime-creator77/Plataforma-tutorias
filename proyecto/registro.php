<?php
    session_start();

    //Si ya ha iniciado sesión no tiene sentido registrarse entonces lo devuelvo a aplicacion.php
    if(isset($_SESSION['usuario'])){
        header('Location: aplicacion.php');
        exit;
    }

    require_once "Usuario.php";
    //Compruebo si se ha pulsado el botón registrar
    if (isset($_POST['registrar'])) {

        try {
            //Me conecto a la BBDD con PDO, los errores se lanzan como excepciones
            $conexion = new PDO('mysql:host=localhost;dbname=proyectointermodular;charset=utf8mb4', 'root', 'Ciclo2GS');
        }catch (PDOException $e){ //si hay problema en la conexion manda error
            echo "Error en la conexión";
            exit;
        }

        try {
            //Creo un objeto Usuario y le asigno los datos recibidos por POST, la contraseña se cifra en la clase
            $usuario = new Usuario();
            $usuario->setApellidos($_POST['apellidos']);
            $usuario->setNombre($_POST['nombre']);
            $usuario->setDni($_POST['dni']);
            $usuario->setEmail($_POST['email']);
            $usuario->setPassword($_POST['password']);
            //Solo acepto los roles permitidos, si llega otro valor lo tomo como alumno
            $rolRecibido = $_POST['rol'] ?? '';
            $usuario->setRol(in_array($rolRecibido, ['alumno', 'maestro']) ? $rolRecibido : 'alumno');
            $usuario->setDescripcion($_POST['descripcion']);

            //Recojo los datos del objeto Usuario
            $apellidos = $usuario->getApellidos();
            $nombre = $usuario->getNombre();
            $dni = $usuario->getDni();
            $email = $usuario->getEmail();
            $password = $usuario->getPassword();
            $rol = $usuario->getRol();
            $descripcion = $usuario->getDescripcion();

            //Compruebo que no exista ya un usuario con ese email o DNI
            $sql = "SELECT id FROM usuarios WHERE email = :email OR dni = :dni";
            $consulta = $conexion->prepare($sql);
            $consulta->bindParam(':email', $email);
            $consulta->bindParam(':dni', $dni);
            $consulta->execute();

            //Número de usuarios que ya tienen ese email o DNI, si es 0 no hay ninguno
            $existe = $consulta->rowCount();
            $consulta = null;

            if ($existe > 0) {
                $_SESSION['error'] = "<h3 style='color: red'>Ya existe un usuario con ese email o DNI</h3>";
            } else {
                //La consulta sql con los datos que recibe el POST
                $sql = "INSERT INTO usuarios (nombre, apellidos, dni, email, password, rol, descripcion)
                        VALUES (:nombre, :apellidos, :dni, :email, :password, :rol, :a)";
                $consulta = $conexion->prepare($sql);

                //Asocio los datos del usuario a los parámetros de la consulta
                $consulta->bindParam(':nombre', $nombre);
                $consulta->bindParam(':apellidos', $apellidos);
                $consulta->bindParam(':dni', $dni);
                $consulta->bindParam(':email', $email);
                $consulta->bindParam(':password', $password);
                $consulta->bindParam(':rol', $rol);
                $consulta->bindParam(':descripcion', $descripcion);

                //Ejecuto la consulta
                $resultado = $consulta->execute();

                $consulta = null;
                $conexion = null;

                //Compruebo si la consulta se ha ejecutado correctamente
                if ($resultado) {
                    //Registro correcto: vuelvo al login con un mensaje de que ya se ha registrado
                    $_SESSION['error'] = "<h3 style='color: green'>Registro completado, ya puedes iniciar sesión</h3>";
                    header('Location: index.php');
                    exit;
                }
            }
        }catch (PDOException $e){
            //Si salta por clave única (email o DNI repetidos) el código es 23000
            if ($e->getCode() == 23000) {
                $_SESSION['error'] = "<h3 style='color: red'>Ya existe un usuario con ese email o DNI</h3>";
            } else {
                $_SESSION['error'] = "<h3 style='color: red'>Error al registrar el usuario</h3>";
            }
        } catch (Exception $e){
            //Si algo falla muestro un mensaje de error
            $_SESSION['error'] = "<h3 style='color: red'>Error al registrar el usuario</h3>";
        }

        $conexion = null;
        header('Location: registro.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <style>
        body{
            background-color: navy;
        }

        .regitro{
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

        textarea{
            resize: vertical;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }
    </style>
</head>
<body>

    <!--Un formulario para recoger los datos para realizar el registro-->
    <div class="regitro">
        <h1>Registro</h1>
        <form action="registro.php" method="post">
            <p>Nombre:</p>
            <input type="text" name="nombre" placeholder="Nombre" required><br>
            <p>Apellidos:</p>
            <input type="text" name="apellidos" placeholder="Apellidos" required><br>
            <p>DNI:</p>
            <input type="text" name="dni" placeholder="DNI" maxlength="9" required><br>
            <p>Email:</p>
            <input type="email" name="email" placeholder="Email" required><br>
            <p>Contraseña:</p>
            <input type="password" name="password" placeholder="Password" required><br>
            <p>Rol:</p>
            <select name="rol" required>
                <option value="alumno">Alumno</option>
                <option value="maestro">Maestro</option>
            </select><br>
            <p>Curso:</p>
            <input type="text" name="descripcion" placeholder="Curso" required><br><br><br>
            <input type="submit" name="registrar" value="Registrarme" class="boton">
        </form>
        <br><br>

        <?php
        //Muestro el mensaje de la sesión error si existe y lo borro
        if(isset($_SESSION['error'])){
            echo $_SESSION['error'];
            unset($_SESSION['error']);
        }
        ?>

        <!--Pongo un botón para iniciar sesión en caso de que ya lo esté-->
        <p>¿Ya estás registrado?</p>
        <form action="index.php" method="post">
            <input type="submit" name="" class="boton" value="Iniciar Sesión">
        </form>
    </div>
</body>
</html>

