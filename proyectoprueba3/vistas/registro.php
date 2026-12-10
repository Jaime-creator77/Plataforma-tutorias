<?php $titulo = 'Registro'; require 'cabecera.php'; ?>

<div class="tarjeta">
    <h1>Crear cuenta</h1>
    <p class="subtitulo">Rellena tus datos para registrarte.</p>

    <form action="registro.php" method="post">
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre" autocomplete="given-name" required>
        </div>
        <div class="campo">
            <label for="apellidos">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos" autocomplete="family-name" required>
        </div>
        <div class="campo">
            <label for="dni">DNI</label>
            <input type="text" id="dni" name="dni" placeholder="12345678A" maxlength="9" required>
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" autocomplete="email" required>
        </div>
        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Contraseña" autocomplete="new-password" required>
        </div>
        <div class="campo">
            <label for="rol">Rol</label>
            <select id="rol" name="rol" required>
                <option value="alumno">Alumno</option>
                <option value="profesor">Profesor</option>
            </select>
        </div>
        <div class="campo">
            <label for="descripcion">Curso</label>
            <input type="text" id="descripcion" name="descripcion" placeholder="Curso" required>
        </div>
        <input type="submit" name="registrar" value="Registrarme" class="boton boton--bloque">
    </form>
</div>

<p style="text-align:center">¿Ya estás registrado?</p>
<a href="login.php" class="boton boton--sec boton--bloque">Iniciar sesión</a>

<?php require 'pie.php'; ?>
