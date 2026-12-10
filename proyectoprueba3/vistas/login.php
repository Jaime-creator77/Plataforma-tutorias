<?php $titulo = 'Iniciar sesión'; require 'cabecera.php'; ?>

<div class="tarjeta">
    <h1>Iniciar sesión</h1>
    <p class="subtitulo">Accede para gestionar tus tutorías.</p>

    <form action="login.php" method="post">
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" autocomplete="email" required>
        </div>
        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Tu contraseña" autocomplete="current-password" required>
        </div>
        <input type="submit" name="login" value="Iniciar sesión" class="boton boton--bloque">
    </form>
</div>

<p style="text-align:center">¿No estás registrado?</p>
<a href="registro.php" class="boton boton--sec boton--bloque">Registrarme</a>

<?php require 'pie.php'; ?>
