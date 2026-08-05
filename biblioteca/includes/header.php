<?php
require_once __DIR__ . '/../config/config.php';
if (!isset($titulo_pagina)) {
    $titulo_pagina = 'Biblioteca';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo_pagina) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

<header>
    <h1>📚 Sistema de Biblioteca</h1>
    <nav>
        <a href="<?= BASE_URL ?>/index.php">Inicio</a>
        <a href="<?= BASE_URL ?>/libros/listar.php">Libros</a>
        <a href="<?= BASE_URL ?>/usuarios/listar.php">Usuarios</a>
        <a href="<?= BASE_URL ?>/prestamos/listar.php">Préstamos</a>
    </nav>
</header>
<main>
