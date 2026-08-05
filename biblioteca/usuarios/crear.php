<?php
require_once __DIR__ . '/../config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre']);
    $email    = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);

    if ($nombre === '') {
        $error = 'El nombre es obligatorio.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, telefono, fecha_registro) VALUES (?, ?, ?, CURDATE())");
        $stmt->execute([$nombre, $email, $telefono]);
        header('Location: listar.php?msg=ok');
        exit;
    }
}

$titulo_pagina = 'Registrar usuario - Biblioteca';
require __DIR__ . '/../includes/header.php';
?>

<h2>Registrar usuario</h2>

<?php if ($error): ?><p class="mensaje error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
    <label>Nombre completo:
        <input type="text" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
    </label>
    <label>Email:
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    </label>
    <label>Teléfono:
        <input type="text" name="telefono" value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
    </label>
    <button type="submit">Guardar</button>
</form>

<p><a href="listar.php">Volver al listado</a></p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
