<?php
require_once __DIR__ . '/../config/conexion.php';

$id = (int) ($_GET['id'] ?? 0);

// No permitir eliminar si el libro tiene préstamos sin devolver
$stmt = $pdo->prepare("SELECT COUNT(*) FROM prestamos WHERE libro_id = ? AND estado = 'prestado'");
$stmt->execute([$id]);
$prestamosActivos = $stmt->fetchColumn();

if ($prestamosActivos > 0) {
    header('Location: listar.php?msg=error');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM libros WHERE id = ?");
$stmt->execute([$id]);

header('Location: listar.php?msg=ok');
exit;
