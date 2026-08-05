<?php
require_once __DIR__ . '/../config/conexion.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM libros WHERE id = ?");
$stmt->execute([$id]);
$libro = $stmt->fetch();

if (!$libro) {
    header('Location: listar.php?msg=error');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo             = trim($_POST['titulo']);
    $autor              = trim($_POST['autor']);
    $isbn               = trim($_POST['isbn']);
    $categoria          = trim($_POST['categoria']);
    $cantidadTotal      = (int) $_POST['cantidad_total'];
    $cantidadDisponible = (int) $_POST['cantidad_disponible'];

    if ($titulo === '' || $autor === '' || $cantidadTotal < 1 || $cantidadDisponible < 0 || $cantidadDisponible > $cantidadTotal) {
        $error = 'Revisá los datos: la cantidad disponible no puede superar el total.';
        $libro = array_merge($libro, $_POST);
    } else {
        $stmt = $pdo->prepare("UPDATE libros SET titulo=?, autor=?, isbn=?, categoria=?, cantidad_total=?, cantidad_disponible=? WHERE id=?");
        $stmt->execute([$titulo, $autor, $isbn, $categoria, $cantidadTotal, $cantidadDisponible, $id]);
        header('Location: listar.php?msg=ok');
        exit;
    }
}

$titulo_pagina = 'Editar libro - Biblioteca';
require __DIR__ . '/../includes/header.php';
?>

<h2>Editar libro</h2>

<?php if ($error): ?><p class="mensaje error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
    <label>Título:
        <input type="text" name="titulo" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
    </label>
    <label>Autor:
        <input type="text" name="autor" value="<?= htmlspecialchars($libro['autor']) ?>" required>
    </label>
    <label>ISBN:
        <input type="text" name="isbn" value="<?= htmlspecialchars($libro['isbn']) ?>">
    </label>
    <label>Categoría:
        <input type="text" name="categoria" value="<?= htmlspecialchars($libro['categoria']) ?>">
    </label>
    <label>Cantidad total:
        <input type="number" name="cantidad_total" min="1" value="<?= htmlspecialchars($libro['cantidad_total']) ?>" required>
    </label>
    <label>Cantidad disponible:
        <input type="number" name="cantidad_disponible" min="0" value="<?= htmlspecialchars($libro['cantidad_disponible']) ?>" required>
    </label>
    <button type="submit">Guardar cambios</button>
</form>

<p><a href="listar.php">Volver al listado</a></p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
