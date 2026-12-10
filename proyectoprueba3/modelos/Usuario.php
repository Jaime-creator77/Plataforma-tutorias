<?php
require_once __DIR__ . '/Conexion.php';

class Usuario
{
    private $id;
    private $nombre;
    private $apellidos;
    private $dni;
    private $email;
    private $password;
    private $rol;
    private $descripcion;

    public function __get($atributo){
        return $this->$atributo;
    }

    public function __set($atributo,$valor){

        if($atributo == 'password'){
            $this->password = password_hash($valor, PASSWORD_DEFAULT);
        }else{
            $this->$atributo = $valor;
        }

    }

    //Devuelve el Usuario si el email y la contraseña son correctos, si no devuelve null
    public static function autenticar($email, $password)
    {
        $conexion = Conexion::conectar();
        $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE email = :email");
        $consulta->execute([':email' => $email]);
        $fila = $consulta->fetch();

        if ($fila && password_verify($password, $fila['password'])) {
            $u = new Usuario();
            //Dentro de la clase se asigna directo, así el password no se vuelve a cifrar
            $u->id = $fila['id'];
            $u->nombre = $fila['nombre'];
            $u->apellidos = $fila['apellidos'];
            $u->dni = $fila['dni'];
            $u->email = $fila['email'];
            $u->password = $fila['password'];
            $u->rol = $fila['rol'];
            $u->descripcion = $fila['descripcion'];
            return $u;
        }
        return null;
    }

    //Comprueba si ya existe un usuario con ese email o DNI
    public function existe()
    {
        $conexion = Conexion::conectar();
        $consulta = $conexion->prepare("SELECT id FROM usuarios WHERE email = :email OR dni = :dni");
        $consulta->execute([':email' => $this->email, ':dni' => $this->dni]);
        return $consulta->fetch() !== false;
    }

    public function guardar()
    {
        $conexion = Conexion::conectar();
        $sql = "INSERT INTO usuarios (nombre, apellidos, dni, email, password, rol, descripcion)
                VALUES (:nombre, :apellidos, :dni, :email, :password, :rol, :descripcion)";
        $consulta = $conexion->prepare($sql);
        return $consulta->execute([
            ':nombre' => $this->nombre,
            ':apellidos' => $this->apellidos,
            ':dni' => $this->dni,
            ':email' => $this->email,
            ':password' => $this->password,
            ':rol' => $this->rol,
            ':descripcion' => $this->descripcion
        ]);
    }

    //Lista de profesores para el filtro de huecos libres
    public static function listarProfesores()
    {
        $conexion = Conexion::conectar();
        return $conexion->query("SELECT id, nombre, apellidos FROM usuarios WHERE rol = 'profesor' ORDER BY apellidos, nombre")->fetchAll();
    }
}
