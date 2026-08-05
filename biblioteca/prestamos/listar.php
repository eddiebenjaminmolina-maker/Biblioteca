<?php
require_once __DIR__ . '/../config/conexion.php';

$sql = "SELECT p.*, l.titulo AS libro_titulo, u.nombre AS usuario_nombre
        FROM prestamos p
        JOIN libros l ON p.libro_id = l.id
        JOIN usuarios u ON p.usuario_id = u.id
        ORDER BY p.estado = 'prestado' DESC, p.fecha_prestamo DESC";
$prestamos = $pdo->query($sql)->fetchAll();

$titulo_pagina = 'Préstamos - Biblioteca';
require __DIR__ . '/../includes/header.php';
?>

<h2>Préstamos</h2>
<a href="crear.php" class="boton">+ Nuevo préstamo</a>

<?php if (isset($_GET['msg'])): ?>
    <p class="mensaje"><?= $_GET['msg'] === 'ok' ? 'Operación realizada con éxito.' : 'Ocurrió un error.' ?></p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Libro</th>
            <th>Usuario</th>
            <th>Fecha préstamo</th>
            <th>Devolución esperada</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($prestamos as $p): ?>
        <?php $vencido = $p['estado'] === 'prestado' && $p['fecha_devolucion_esperada'] < date('Y-m-d'); ?>
        <tr class="<?= $vencido ? 'vencido' : '' ?>">
            <td><?= htmlspecialchars($p['libro_titulo']) ?></td>
            <td><?= htmlspecialchars($p['usuario_nombre']) ?></td>
            <td><?= htmlspecialchars($p['fecha_prestamo']) ?></td>
            <td><?= htmlspecialchars($p['fecha_devolucion_esperada']) ?></td>
            <td><?= $p['estado'] === 'prestado' ? ($vencido ? 'Vencido' : 'Prestado') : 'Devuelto' ?></td>
            <td>
                <?php if ($p['estado'] === 'prestado'): ?>
                <a href="devolver.php?id=<?= $p['id'] ?>" onclick="return confirm('¿Marcar como devuelto?')">Marcar devuelto</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($prestamos)): ?>
        <tr><td colspan="6">No hay préstamos registrados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>
