<?php $titulo = 'Huecos libres'; $ancho = '900px'; require 'cabecera.php'; ?>

<h1>Huecos libres</h1>

<!--Filtro por maestro-->
<form action="huecos.php" method="get">
    <label>Maestro:
        <select name="profesor">
            <option value="">Todos</option>
            <?php foreach ($maestros as $m): ?>
                <option value="<?php echo $m['id']; ?>" <?php echo $profesorId === (int)$m['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($m['nombre'] . ' ' . $m['apellidos']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <input type="submit" value="Filtrar" class="boton">
</form>
<br>

<?php if (empty($porDia)): ?>
    <p>No hay huecos libres por el momento.</p>
<?php else: ?>
    <?php foreach ($porDia as $fecha => $huecos): ?>
        <div class="dia">
            <h2><?php echo htmlspecialchars(fechaLarga($fecha)); ?></h2>
            <ul>
                <?php foreach ($huecos as $h): ?>
                    <li>
                        <b><?php echo substr($h['hora_inicio'], 0, 5); ?> - <?php echo substr($h['hora_fin'], 0, 5); ?></b>
                        &nbsp;&nbsp;<?php echo htmlspecialchars($h['nombre'] . ' ' . $h['apellidos']); ?>
                        <form action="huecos.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $h['id']; ?>">
                            <input type="text" name="comentario" placeholder="¿Qué duda quieres resolver?" maxlength="255" required>
                            <input type="submit" name="reservar" value="Reservar" class="boton">
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require 'pie.php'; ?>
