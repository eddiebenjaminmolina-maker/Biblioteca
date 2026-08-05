<?php
require_once __DIR__ . '/../config/conexion.php';

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY nombre")->fetchAll();

$titulo_pagina = 'Usuarios - Biblioteca';
require __DIR__ . '/../includes/header.php';
?>

<h2>Usuarios</h2>
<a href="crear.php" class="boton">+ Registrar usuario</a>

<?php if (isset($_GET['msg'])): ?>
    <p class="mensaje <?= $_GET['msg'] !== 'ok' ? 'error' : '' ?>">
        <?= $_GET['msg'] === 'ok' ? 'Operación realizada con éxito.' : 'No se pudo eliminar: el usuario tiene préstamos activos.' ?>
    </p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Fecha de registro</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $usuario): ?>
        <tr>
            <td><?= htmlspecialchars($usuario['nombre']) ?></td>
            <td><?= htmlspecialchars($usuario['email']) ?></td>
            <td><?= htmlspecialchars($usuario['telefono']) ?></td>
            <td><?= htmlspecialchars($usuario['fecha_registro']) ?></td>
            <td>
                <a href="editar.php?id=<?= $usuario['id'] ?>">Editar</a>
                <a href="eliminar.php?id=<?= $usuario['id'] ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($usuarios)): ?>
        <tr><td colspan="5">No hay usuarios registrados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>
