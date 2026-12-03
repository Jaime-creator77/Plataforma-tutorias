<?php
//Convierte 2026-12-03 en "Jueves, 3 de diciembre de 2026"
function fechaLarga($fecha)
{
    $dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
    $meses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $d = new DateTime($fecha);
    return $dias[(int)$d->format('w')] . ', ' . $d->format('j') . ' de ' . $meses[(int)$d->format('n')] . ' de ' . $d->format('Y');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo ?? 'Tutorías'); ?></title>
    <style>
        body{
            background-color: navy;
            padding: 40px 10px;
        }

        .contenido{
            background-color: white;
            width: <?php echo $ancho ?? '30%'; ?>;
            margin: auto;
            padding: 50px;
            border-radius: 30px;
            box-sizing: border-box;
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

        a.boton{
            display: inline-block;
            line-height: 30px;
            text-align: center;
            text-decoration: none;
        }

        .menu{ display: flex; gap: 20px; align-items: center; margin-bottom: 20px; }
        .menu a{ color: navy; font-weight: bold; }
        .menu form{ margin-left: auto; }

        .error{ color: red; font-weight: bold; }
        .ok{ color: green; font-weight: bold; }

        textarea{ resize: vertical; width: 100%; max-width: 100%; box-sizing: border-box; }

        table{ width: 100%; border-collapse: collapse; }
        th, td{ text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }

        .dia h2{ background: navy; color: yellow; padding: 8px 15px; border-radius: 15px; font-size: 1.1em; }
        .dia ul{ list-style: none; padding: 0; }
        .dia li{ padding: 8px 15px; border-bottom: 1px solid #ddd; }
        .dia li form{ display: flex; gap: 10px; align-items: center; margin-top: 6px; }
        .dia li input[type=text]{ flex: 1; }
    </style>
</head>
<body>
<div class="contenido">

<?php if (isset($_SESSION['usuario'])): ?>
    <div class="menu">
        <a href="aplicacion.php">Inicio</a>
        <?php if ($_SESSION['rol'] === 'alumno'): ?>
            <a href="huecos.php">Huecos libres</a>
            <a href="citas.php">Mis citas</a>
        <?php else: ?>
            <a href="horarios.php">Mis horarios</a>
        <?php endif; ?>
        <form action="logout.php" method="post">
            <input type="submit" name="logout" value="Cerrar Sesión" class="boton">
        </form>
    </div>
<?php endif; ?>

<?php
    //Muestro los mensajes de la sesión si existen y los borro para que no se enseñen de nuevo
    if (isset($_SESSION['error'])) {
        echo "<p class='error'>" . htmlspecialchars($_SESSION['error']) . "</p>";
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['ok'])) {
        echo "<p class='ok'>" . htmlspecialchars($_SESSION['ok']) . "</p>";
        unset($_SESSION['ok']);
    }
?>
