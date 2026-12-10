<?php
require_once __DIR__ . '/Conexion.php';

class Horario
{
    private $id;
    private $profesor_id;
    private $fecha;        //Y-m-d
    private $hora_inicio;  //H:i
    private $hora_fin;     //H:i
    private $estado = 'libre';

    public function __get($atributo){
        return $this->$atributo;
    }

    public function __set($atributo,$valor){
        $this->$atributo = $valor;
    }

    //Devuelve un texto con el error si los datos no son válidos, o null si está todo bien
    public function validar()
    {
        $fecha = DateTime::createFromFormat('Y-m-d', $this->fecha);
        $inicio = DateTime::createFromFormat('H:i', $this->hora_inicio);
        $fin = DateTime::createFromFormat('H:i', $this->hora_fin);

        if (!$fecha || $fecha->format('Y-m-d') !== $this->fecha) {
            return 'La fecha no es válida';
        }
        if (!$inicio || $inicio->format('H:i') !== $this->hora_inicio || !$fin || $fin->format('H:i') !== $this->hora_fin) {
            return 'La hora de inicio o de fin no es válida';
        }
        if ($this->hora_fin <= $this->hora_inicio) {
            return 'La hora de fin debe ser posterior a la de inicio';
        }
        if (new DateTime($this->fecha . ' ' . $this->hora_inicio) <= new DateTime()) {
            return 'No puedes publicar un horario que ya ha pasado';
        }
        return null;
    }

    //¿Se pisa con otro horario del mismo profesor ese día?
    public function solapa()
    {
        $conexion = Conexion::conectar();
        $sql = "SELECT id FROM horarios
                WHERE profesor_id = :profesor AND fecha = :fecha
                AND hora_inicio < :fin AND hora_fin > :inicio";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            ':profesor' => $this->profesor_id,
            ':fecha' => $this->fecha,
            ':inicio' => $this->hora_inicio,
            ':fin' => $this->hora_fin
        ]);
        return $consulta->fetch() !== false;
    }

    public function guardar()
    {
        $conexion = Conexion::conectar();
        $sql = "INSERT INTO horarios (profesor_id, fecha, hora_inicio, hora_fin, estado)
                VALUES (:profesor, :fecha, :inicio, :fin, :estado)";
        $consulta = $conexion->prepare($sql);
        return $consulta->execute([
            ':profesor' => $this->profesor_id,
            ':fecha' => $this->fecha,
            ':inicio' => $this->hora_inicio,
            ':fin' => $this->hora_fin,
            ':estado' => $this->estado
        ]);
    }

    //Huecos libres futuros de todos los profesores, o de uno concreto si se pasa su id
    public static function huecosLibres($profesorId = null)
    {
        $conexion = Conexion::conectar();
        $sql = "SELECT h.id, h.fecha, h.hora_inicio, h.hora_fin, u.nombre, u.apellidos
                FROM horarios h
                JOIN usuarios u ON u.id = h.profesor_id
                WHERE h.estado = 'libre'
                AND (h.fecha > :hoy OR (h.fecha = :hoy2 AND h.hora_inicio > :ahora))";
        $parametros = [':hoy' => date('Y-m-d'), ':hoy2' => date('Y-m-d'), ':ahora' => date('H:i:s')];

        if ($profesorId !== null) {
            $sql .= " AND h.profesor_id = :profesor";
            $parametros[':profesor'] = $profesorId;
        }
        $sql .= " ORDER BY h.fecha, h.hora_inicio";

        $consulta = $conexion->prepare($sql);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    //Horarios publicados por un profesor (de hoy en adelante), con el alumno que reservó si lo hay
    public static function delProfesor($profesorId)
    {
        $conexion = Conexion::conectar();
        $consulta = $conexion->prepare("SELECT h.id, h.fecha, h.hora_inicio, h.hora_fin, h.estado, h.comentario,
                                               a.nombre, a.apellidos
                                        FROM horarios h
                                        LEFT JOIN usuarios a ON a.id = h.alumno_id
                                        WHERE h.profesor_id = :profesor AND h.fecha >= :hoy
                                        ORDER BY h.fecha, h.hora_inicio");
        $consulta->execute([':profesor' => $profesorId, ':hoy' => date('Y-m-d')]);
        return $consulta->fetchAll();
    }

    //Un profesor solo puede borrar sus propios horarios y solo si siguen libres
    public static function eliminar($id, $profesorId)
    {
        $conexion = Conexion::conectar();
        $consulta = $conexion->prepare("DELETE FROM horarios WHERE id = :id AND profesor_id = :profesor AND estado = 'libre'");
        $consulta->execute([':id' => $id, ':profesor' => $profesorId]);
        return $consulta->rowCount() > 0;
    }

    //Reservar un hueco: solo funciona si sigue libre y no ha pasado
    //(si dos alumnos pulsan a la vez, solo uno lo consigue)
    public static function reservar($id, $alumnoId, $comentario)
    {
        $conexion = Conexion::conectar();
        $consulta = $conexion->prepare("UPDATE horarios
                                        SET estado = 'reservado', alumno_id = :alumno, comentario = :comentario
                                        WHERE id = :id AND estado = 'libre'
                                        AND (fecha > :hoy OR (fecha = :hoy2 AND hora_inicio > :ahora))");
        $consulta->execute([
            ':alumno' => $alumnoId,
            ':comentario' => $comentario,
            ':id' => $id,
            ':hoy' => date('Y-m-d'),
            ':hoy2' => date('Y-m-d'),
            ':ahora' => date('H:i:s')
        ]);
        return $consulta->rowCount() > 0;
    }

    //Cancelar una cita: solo el alumno que la reservó, y el hueco vuelve a quedar libre
    public static function cancelar($id, $alumnoId)
    {
        $conexion = Conexion::conectar();
        $consulta = $conexion->prepare("UPDATE horarios
                                        SET estado = 'libre', alumno_id = NULL, comentario = NULL
                                        WHERE id = :id AND alumno_id = :alumno");
        $consulta->execute([':id' => $id, ':alumno' => $alumnoId]);
        return $consulta->rowCount() > 0;
    }

    //Citas futuras de un alumno
    public static function citasDelAlumno($alumnoId)
    {
        $conexion = Conexion::conectar();
        $consulta = $conexion->prepare("SELECT h.id, h.fecha, h.hora_inicio, h.hora_fin, h.comentario,
                                               u.nombre, u.apellidos
                                        FROM horarios h
                                        JOIN usuarios u ON u.id = h.profesor_id
                                        WHERE h.alumno_id = :alumno AND h.fecha >= :hoy
                                        ORDER BY h.fecha, h.hora_inicio");
        $consulta->execute([':alumno' => $alumnoId, ':hoy' => date('Y-m-d')]);
        return $consulta->fetchAll();
    }
}
