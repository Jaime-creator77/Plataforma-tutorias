<?php $titulo = 'Inicio'; $ancho = '800px'; require 'cabecera.php'; ?>

<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>

<div class="tarjeta tarjeta--caja">
    <dl class="perfil">
        <div>
            <dt>Email</dt>
            <dd><?php echo htmlspecialchars($_SESSION['email']); ?></dd>
        </div>
        <div>
            <dt>Rol</dt>
            <dd><?php echo htmlspecialchars(ucfirst($_SESSION['rol'])); ?></dd>
        </div>
        <div>
            <dt>Curso</dt>
            <dd><?php echo htmlspecialchars($_SESSION['descripcion']); ?></dd>
        </div>
    </dl>
</div>

<div class="accesos">
    <?php if ($_SESSION['rol'] === 'alumno'): ?>
        <a href="huecos.php" class="acceso">
            <strong>Huecos libres</strong>
            <small>Consulta y reserva tutorías con los profesores.</small>
        </a>
        <a href="citas.php" class="acceso">
            <strong>Mis citas</strong>
            <small>Revisa o cancela tus citas reservadas.</small>
        </a>
    <?php else: ?>
        <a href="horarios.php" class="acceso">
            <strong>Mis horarios</strong>
            <small>Publica tu disponibilidad y consulta las reservas.</small>
        </a>
    <?php endif; ?>
</div>

<?php require 'pie.php'; ?>
