<?php
//Convierte 2026-12-03 en "Jueves, 3 de diciembre de 2026"
function fechaLarga($fecha)
{
    $dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
    $meses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $d = new DateTime($fecha);
    return $dias[(int)$d->format('w')] . ', ' . $d->format('j') . ' de ' . $meses[(int)$d->format('n')] . ' de ' . $d->format('Y');
}

//Página actual, para marcar el enlace activo del menú
$paginaActual = basename($_SERVER['SCRIPT_NAME']);
function claseMenu($pagina)
{
    global $paginaActual;
    return $paginaActual === $pagina ? ' class="activo"' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo ?? 'Tutorías'); ?> · Tutorías</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>

<header class="topbar">
    <div class="topbar__inner">
        <a href="<?php echo isset($_SESSION['usuario']) ? 'aplicacion.php' : 'login.php'; ?>" class="marca">Tutorías</a>
        <?php if (isset($_SESSION['usuario'])): ?>
            <nav class="nav">
                <a href="aplicacion.php"<?php echo claseMenu('aplicacion.php'); ?>>Inicio</a>
                <?php if ($_SESSION['rol'] === 'alumno'): ?>
                    <a href="huecos.php"<?php echo claseMenu('huecos.php'); ?>>Huecos libres</a>
                    <a href="citas.php"<?php echo claseMenu('citas.php'); ?>>Mis citas</a>
                <?php else: ?>
                    <a href="horarios.php"<?php echo claseMenu('horarios.php'); ?>>Mis horarios</a>
                <?php endif; ?>
            </nav>
            <form action="logout.php" method="post">
                <input type="submit" name="logout" value="Cerrar sesión" class="boton">
            </form>
        <?php endif; ?>
    </div>
</header>

<main class="contenedor">
<div class="interior<?php echo isset($ancho) ? ' interior--ancho' : ''; ?>">

<?php
    //Muestro los mensajes de la sesión si existen y los borro para que no se enseñen de nuevo
    if (isset($_SESSION['error'])) {
        echo "<div class='aviso error' role='alert'>" . htmlspecialchars($_SESSION['error']) . "</div>";
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['ok'])) {
        echo "<div class='aviso ok' role='status'>" . htmlspecialchars($_SESSION['ok']) . "</div>";
        unset($_SESSION['ok']);
    }
?>
