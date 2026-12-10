<?php $titulo = 'Mis horarios'; $ancho = '1000px'; require 'cabecera.php'; ?>

<h1>Mis horarios</h1>

<div class="tarjeta tarjeta--caja">
    <h2>Publicar nuevo horario</h2>
    <form action="horarios.php" method="post" class="form-linea form-linea--horario">
        <div class="campo">
            <label for="fecha">Fecha</label>
            <input type="date" id="fecha" name="fecha" min="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="campo">
            <label for="hora_inicio">Desde</label>
            <input type="time" id="hora_inicio" name="hora_inicio" required>
        </div>
        <div class="campo">
            <label for="hora_fin">Hasta</label>
            <input type="time" id="hora_fin" name="hora_fin" required>
        </div>
        <input type="submit" name="publicar" value="Publicar" class="boton">
    </form>
</div>

<h2>Horarios publicados</h2>
<?php if (empty($horarios)): ?>
    <p class="vacio">Todavía no has publicado ningún horario.</p>
<?php else: ?>
    <div class="tarjeta tarjeta--tabla">
        <table class="tabla">
            <thead>
                <tr><th>Fecha</th><th>Horario</th><th>Estado</th><th>Alumno</th><th>Duda</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($horarios as $h): ?>
                <tr>
                    <td data-label="Fecha"><?php echo htmlspecialchars(fechaLarga($h['fecha'])); ?></td>
                    <td data-label="Horario"><?php echo substr($h['hora_inicio'], 0, 5); ?> - <?php echo substr($h['hora_fin'], 0, 5); ?></td>
                    <td data-label="Estado">
                        <span class="etiqueta <?php echo $h['estado'] === 'libre' ? 'libre' : 'reservado'; ?>">
                            <?php echo $h['estado'] === 'libre' ? 'Libre' : 'Reservado'; ?>
                        </span>
                    </td>
                    <td data-label="Alumno"><?php echo htmlspecialchars(trim(($h['nombre'] ?? '') . ' ' . ($h['apellidos'] ?? ''))); ?></td>
                    <td data-label="Duda"><?php echo htmlspecialchars($h['comentario'] ?? ''); ?></td>
                    <td class="acciones">
                        <?php if ($h['estado'] === 'libre'): ?>
                            <form action="horarios.php" method="post" onsubmit="return confirm('¿Eliminar este horario?');">
                                <input type="hidden" name="id" value="<?php echo $h['id']; ?>">
                                <input type="submit" name="eliminar" value="Eliminar" class="boton boton--peligro">
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'pie.php'; ?>
