<?php $titulo = 'Registro'; require 'cabecera.php'; ?>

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
    <input type="text" name="descripcion" placeholder="Curso" required><br><br>
    <input type="submit" name="registrar" value="Registrarme" class="boton">
</form>
<br>

<p>¿Ya estás registrado?</p>
<a href="login.php" class="boton">Iniciar Sesión</a>

<?php require 'pie.php'; ?>
