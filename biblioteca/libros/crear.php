<?php
require_once __DIR__ . '/../config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo']);
    $autor     = trim($_POST['autor']);
    $isbn      = trim($_POST['isbn']);
    $categoria = trim($_POST['categoria']);
    $cantidad  = (int) $_POST['cantidad_total'];

    if ($titulo === '' || $autor === '' || $cantidad < 1) {
        $error = 'Completá título, autor y una cantidad válida.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO libros (titulo, autor, isbn, categoria, cantidad_total, cantidad_disponible) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titulo, $autor, $isbn, $categoria, $cantidad, $cantidad]);
        header('Location: listar.php?msg=ok');
        exit;
    }
}

$titulo_pagina = 'Agregar libro - Biblioteca';
require __DIR__ . '/../includes/header.php';
?>

<h2>Agregar libro</h2>

<?php if ($error): ?><p class="mensaje error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
    <label>Título:
        <input type="text" name="titulo" value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>" required>
    </label>
    <label>Autor:
        <input type="text" name="autor" value="<?= htmlspecialchars($_POST['autor'] ?? '') ?>" required>
    </label>
    <label>ISBN:
        <input type="text" name="isbn" value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>">
    </label>
    <label>Categoría:
        <input type="text" name="categoria" value="<?= htmlspecialchars($_POST['categoria'] ?? '') ?>">
    </label>
    <label>Cantidad de ejemplares:
        <input type="number" name="cantidad_total" min="1" value="<?= htmlspecialchars($_POST['cantidad_total'] ?? 1) ?>" required>
    </label>
    <button type="submit">Guardar</button>
</form>

<p><a href="listar.php">Volver al listado</a></p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
