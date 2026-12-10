<?php $titulo = 'Huecos libres'; $ancho = '800px'; require 'cabecera.php'; ?>

<h1>Huecos libres</h1>

<!--Filtro por profesor-->
<div class="tarjeta tarjeta--caja">
    <form action="huecos.php" method="get" class="form-linea">
        <div class="campo">
            <label for="profesor">Profesor</label>
            <select id="profesor" name="profesor">
                <option value="">Todos</option>
                <?php foreach ($profesores as $p): ?>
                    <option value="<?php echo $p['id']; ?>" <?php echo $profesorId === (int)$p['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p['nombre'] . ' ' . $p['apellidos']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <input type="submit" value="Filtrar" class="boton">
    </form>
</div>

<?php if (empty($porDia)): ?>
    <p class="vacio">No hay huecos libres por el momento.</p>
<?php else: ?>
    <?php foreach ($porDia as $fecha => $huecos): ?>
        <section class="dia">
            <h2><?php echo htmlspecialchars(fechaLarga($fecha)); ?></h2>
            <ul>
                <?php foreach ($huecos as $h): ?>
                    <li>
                        <div class="hueco__info">
                            <span class="hueco__hora"><?php echo substr($h['hora_inicio'], 0, 5); ?> - <?php echo substr($h['hora_fin'], 0, 5); ?></span>
                            <span class="hueco__prof"><?php echo htmlspecialchars($h['nombre'] . ' ' . $h['apellidos']); ?></span>
                        </div>
                        <form action="huecos.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $h['id']; ?>">
                            <input type="text" name="comentario" placeholder="¿Qué duda quieres resolver?" maxlength="255" aria-label="Duda a resolver" required>
                            <input type="submit" name="reservar" value="Reservar" class="boton">
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?php require 'pie.php'; ?>
