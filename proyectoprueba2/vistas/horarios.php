<?php $titulo = 'Mis horarios'; $ancho = '900px'; require 'cabecera.php'; ?>

<h1>Mis horarios</h1>

<h2>Publicar nuevo horario</h2>
<form action="horarios.php" method="post">
    <label>Fecha:
        <input type="date" name="fecha" min="<?php echo date('Y-m-d'); ?>" required>
    </label>
    <label>Desde:
        <input type="time" name="hora_inicio" required>
    </label>
    <label>Hasta:
        <input type="time" name="hora_fin" required>
    </label>
    <input type="submit" name="publicar" value="Publicar" class="boton">
</form>

<h2>Horarios publicados</h2>
<?php if (empty($horarios)): ?>
    <p>Todavía no has publicado ningún horario.</p>
<?php else: ?>
    <table>
        <tr><th>Fecha</th><th>Horario</th><th>Estado</th><th>Alumno</th><th>Duda</th><th></th></tr>
        <?php foreach ($horarios as $h): ?>
            <tr>
                <td><?php echo htmlspecialchars(fechaLarga($h['fecha'])); ?></td>
                <td><?php echo substr($h['hora_inicio'], 0, 5); ?> - <?php echo substr($h['hora_fin'], 0, 5); ?></td>
                <td><?php echo $h['estado'] === 'libre' ? 'Libre' : 'Reservado'; ?></td>
                <td><?php echo htmlspecialchars(trim(($h['nombre'] ?? '') . ' ' . ($h['apellidos'] ?? ''))); ?></td>
                <td><?php echo htmlspecialchars($h['comentario'] ?? ''); ?></td>
                <td>
                    <?php if ($h['estado'] === 'libre'): ?>
                        <form action="horarios.php" method="post" onsubmit="return confirm('¿Eliminar este horario?');">
                            <input type="hidden" name="id" value="<?php echo $h['id']; ?>">
                            <input type="submit" name="eliminar" value="Eliminar" class="boton">
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require 'pie.php'; ?>
