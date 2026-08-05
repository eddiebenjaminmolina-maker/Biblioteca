<?php
require_once __DIR__ . '/../config/conexion.php';

$error = '';

$libros   = $pdo->query("SELECT id, titulo, cantidad_disponible FROM libros WHERE cantidad_disponible > 0 ORDER BY titulo")->fetchAll();
$usuarios = $pdo->query("SELECT id, nombre FROM usuarios ORDER BY nombre")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libroId   = (int) $_POST['libro_id'];
    $usuarioId = (int) $_POST['usuario_id'];
    $dias      = (int) $_POST['dias'];

    if ($libroId < 1 || $usuarioId < 1 || $dias < 1) {
        $error = 'Completá todos los campos.';
    } else {
        $stmt = $pdo->prepare("SELECT cantidad_disponible FROM libros WHERE id = ?");
        $stmt->execute([$libroId]);
        $disponible = $stmt->fetchColumn();

        if ($disponible === false || $disponible < 1) {
            $error = 'El libro seleccionado ya no tiene ejemplares disponibles.';
        } else {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO prestamos (libro_id, usuario_id, fecha_prestamo, fecha_devolucion_esperada, estado) VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL ? DAY), 'prestado')");
            $stmt->execute([$libroId, $usuarioId, $dias]);

            $stmt = $pdo->prepare("UPDATE libros SET cantidad_disponible = cantidad_disponible - 1 WHERE id = ?");
            $stmt->execute([$libroId]);

            $pdo->commit();

            header('Location: listar.php?msg=ok');
            exit;
        }
    }
}

$titulo_pagina = 'Nuevo préstamo - Biblioteca';
require __DIR__ . '/../includes/header.php';
?>

<h2>Nuevo préstamo</h2>

<?php if ($error): ?><p class="mensaje error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
    <label>Libro:
        <select name="libro_id" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach ($libros as $libro): ?>
            <option value="<?= $libro['id'] ?>"><?= htmlspecialchars($libro['titulo']) ?> (<?= $libro['cantidad_disponible'] ?> disponibles)</option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Usuario:
        <select name="usuario_id" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach ($usuarios as $usuario): ?>
            <option value="<?= $usuario['id'] ?>"><?= htmlspecialchars($usuario['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Días de préstamo:
        <input type="number" name="dias" value="7" min="1" required>
    </label>
    <button type="submit">Registrar préstamo</button>
</form>

<p><a href="listar.php">Volver al listado</a></p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
