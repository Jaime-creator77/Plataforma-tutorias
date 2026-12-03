<?php
class Conexion
{
    public static function conectar()
    {
        //Me conecto a la BBDD con PDO, los errores se lanzan como excepciones
        return new PDO('mysql:host=localhost;dbname=proyectointermodular;charset=utf8mb4', 'root', 'Ciclo2GS',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    }
}
