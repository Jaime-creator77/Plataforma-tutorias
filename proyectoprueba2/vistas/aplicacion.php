<?php $titulo = 'Aplicación'; require 'cabecera.php'; ?>

<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>
<p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
<p>Rol: <?php echo htmlspecialchars($_SESSION['rol']); ?></p>
<p>Curso: <?php echo htmlspecialchars($_SESSION['descripcion']); ?></p>

<?php require 'pie.php'; ?>
