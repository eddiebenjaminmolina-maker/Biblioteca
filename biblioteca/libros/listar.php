<?php
require_once __DIR__ . '/../config/conexion.php';

$libros = $pdo->query("SELECT * FROM libros ORDER BY titulo")->fetchAll();

$titulo_pagina = 'Libros - Biblioteca';
require __DIR__ . '/../includes/header.php';
?>

<h2>Libros</h2>
<a href="crear.php" class="boton">+ Agregar libro</a>

<?php if (isset($_GET['msg'])): ?>
    <p class="mensaje <?= $_GET['msg'] !== 'ok' ? 'error' : '' ?>">
        <?= $_GET['msg'] === 'ok' ? 'Operación realizada con éxito.' : 'No se pudo eliminar: el libro tiene préstamos activos.' ?>
    </p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Título</th>
            <th>Autor</th>
            <th>ISBN</th>
            <th>Categoría</th>
            <th>Disponibles</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($libros as $libro): ?>
        <tr>
            <td><?= htmlspecialchars($libro['titulo']) ?></td>
            <td><?= htmlspecialchars($libro['autor']) ?></td>
            <td><?= htmlspecialchars($libro['isbn']) ?></td>
            <td><?= htmlspecialchars($libro['categoria']) ?></td>
            <td><?= (int)$libro['cantidad_disponible'] ?></td>
            <td><?= (int)$libro['cantidad_total'] ?></td>
            <td>
                <a href="editar.php?id=<?= $libro['id'] ?>">Editar</a>
                <a href="eliminar.php?id=<?= $libro['id'] ?>" onclick="return confirm('¿Eliminar este libro?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($libros)): ?>
        <tr><td colspan="7">No hay libros registrados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>
