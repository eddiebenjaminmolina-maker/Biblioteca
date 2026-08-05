<?php
require_once __DIR__ . '/../config/conexion.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM prestamos WHERE id = ? AND estado = 'prestado'");
$stmt->execute([$id]);
$prestamo = $stmt->fetch();

if ($prestamo) {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("UPDATE prestamos SET estado = 'devuelto', fecha_devolucion_real = CURDATE() WHERE id = ?");
    $stmt->execute([$id]);

    $stmt = $pdo->prepare("UPDATE libros SET cantidad_disponible = cantidad_disponible + 1 WHERE id = ?");
    $stmt->execute([$prestamo['libro_id']]);

    $pdo->commit();
}

header('Location: listar.php?msg=ok');
exit;
