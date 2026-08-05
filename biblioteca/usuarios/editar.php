<?php
require_once __DIR__ . '/../config/conexion.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header('Location: listar.php?msg=error');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre']);
    $email    = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);

    if ($nombre === '') {
        $error = 'El nombre es obligatorio.';
        $usuario = array_merge($usuario, $_POST);
    } else {
        $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, email=?, telefono=? WHERE id=?");
        $stmt->execute([$nombre, $email, $telefono, $id]);
        header('Location: listar.php?msg=ok');
        exit;
    }
}

$titulo_pagina = 'Editar usuario - Biblioteca';
require __DIR__ . '/../includes/header.php';
?>

<h2>Editar usuario</h2>

<?php if ($error): ?><p class="mensaje error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post">
    <label>Nombre completo:
        <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
    </label>
    <label>Email:
        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>">
    </label>
    <label>Teléfono:
        <input type="text" name="telefono" value="<?= htmlspecialchars($usuario['telefono']) ?>">
    </label>
    <button type="submit">Guardar cambios</button>
</form>

<p><a href="listar.php">Volver al listado</a></p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
