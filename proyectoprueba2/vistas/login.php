<?php $titulo = 'Login'; require 'cabecera.php'; ?>

<h1>LOGIN</h1>
<form action="login.php" method="post">
    <p>Email:</p>
    <input type="email" name="email" placeholder="Email" required><br>
    <p>Contraseña:</p>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="submit" name="login" value="Iniciar Sesión" class="boton">
</form>
<br>

<p>¿No estás registrado?</p>
<a href="registro.php" class="boton">Registrarme</a>

<?php require 'pie.php'; ?>
