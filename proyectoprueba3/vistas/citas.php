<?php $titulo = 'Mis citas'; $ancho = '1000px'; require 'cabecera.php'; ?>

<h1>Mis citas</h1>

<?php if (empty($citas)): ?>
    <p class="vacio">No tienes ninguna cita reservada. Mira los <a href="huecos.php">huecos libres</a>.</p>
<?php else: ?>
    <div class="tarjeta tarjeta--tabla">
        <table class="tabla">
            <thead>
                <tr><th>Fecha</th><th>Horario</th><th>Profesor</th><th>Mi duda</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($citas as $c): ?>
                <tr>
                    <td data-label="Fecha"><?php echo htmlspecialchars(fechaLarga($c['fecha'])); ?></td>
                    <td data-label="Horario"><?php echo substr($c['hora_inicio'], 0, 5); ?> - <?php echo substr($c['hora_fin'], 0, 5); ?></td>
                    <td data-label="Profesor"><?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellidos']); ?></td>
                    <td data-label="Mi duda"><?php echo htmlspecialchars($c['comentario']); ?></td>
                    <td class="acciones">
                        <form action="citas.php" method="post" onsubmit="return confirm('¿Cancelar esta cita?');">
                            <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                            <input type="submit" name="cancelar" value="Cancelar" class="boton boton--peligro">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'pie.php'; ?>
