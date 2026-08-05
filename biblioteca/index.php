<?php
require_once __DIR__ . '/config/conexion.php';

$totalLibros      = $pdo->query("SELECT COUNT(*) FROM libros")->fetchColumn();
$totalUsuarios    = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$prestamosActivos = $pdo->query("SELECT COUNT(*) FROM prestamos WHERE estado = 'prestado'")->fetchColumn();
$prestamosVencidos = $pdo->query("SELECT COUNT(*) FROM prestamos WHERE estado = 'prestado' AND fecha_devolucion_esperada < CURDATE()")->fetchColumn();

$titulo_pagina = 'Inicio - Biblioteca';
require __DIR__ . '/includes/header.php';
?>

<h2>Panel general</h2>
<div class="tarjetas">
    <div class="tarjeta">
        <h3><?= $totalLibros ?></h3>
        <p>Libros registrados</p>
    </div>
    <div class="tarjeta">
        <h3><?= $totalUsuarios ?></h3>
        <p>Usuarios registrados</p>
    </div>
    <div class="tarjeta">
        <h3><?= $prestamosActivos ?></h3>
        <p>Préstamos activos</p>
    </div>
    <div class="tarjeta <?= $prestamosVencidos > 0 ? 'alerta' : '' ?>">
        <h3><?= $prestamosVencidos ?></h3>
        <p>Préstamos vencidos</p>
    </div>
</div>

<h2>Accesos rápidos</h2>
<div class="d-grid gap-2">
    <a href="libros/crear.php" class="btn btn-primary">Agregar nuevo libro</a>
    <a href="usuarios/crear.php" class="btn btn-primary">Registrar nuevo usuario</a>
    <a href="prestamos/crear.php" class="btn btn-primary">Registrar nuevo préstamo</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
