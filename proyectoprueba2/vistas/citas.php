<?php $titulo = 'Mis citas'; $ancho = '900px'; require 'cabecera.php'; ?>

<h1>Mis citas</h1>

<?php if (empty($citas)): ?>
    <p>No tienes ninguna cita reservada. Mira los <a href="huecos.php">huecos libres</a>.</p>
<?php else: ?>
    <table>
        <tr><th>Fecha</th><th>Horario</th><th>Maestro</th><th>Mi duda</th><th></th></tr>
        <?php foreach ($citas as $c): ?>
            <tr>
                <td><?php echo htmlspecialchars(fechaLarga($c['fecha'])); ?></td>
                <td><?php echo substr($c['hora_inicio'], 0, 5); ?> - <?php echo substr($c['hora_fin'], 0, 5); ?></td>
                <td><?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellidos']); ?></td>
                <td><?php echo htmlspecialchars($c['comentario']); ?></td>
                <td>
                    <form action="citas.php" method="post" onsubmit="return confirm('¿Cancelar esta cita?');">
                        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                        <input type="submit" name="cancelar" value="Cancelar" class="boton">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require 'pie.php'; ?>
