<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Inicializar o normalizar productos
if (!isset($_SESSION['productos']) || empty($_SESSION['productos'])) {
    $_SESSION['productos'] = [
        ['nombre' => 'Cerveza', 'stock' => 10, 'precio' => 3000.00],
        ['nombre' => 'Whisky', 'stock' => 5, 'precio' => 25000.00],
        ['nombre' => 'Vodka', 'stock' => 8, 'precio' => 12000.00]
    ];
}

// Forzar tipos numéricos
foreach ($_SESSION['productos'] as &$producto) {
    $producto['stock'] = (int)$producto['stock'];
    $producto['precio'] = (float)$producto['precio'];
}
unset($producto);

// Cálculos
$totalProductos = count($_SESSION['productos']);
$totalStock = array_sum(array_column($_SESSION['productos'], 'stock'));
$valorTotal = array_reduce($_SESSION['productos'], function($total, $p) {
    return $total + ($p['stock'] * $p['precio']);
}, 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Sistema de Gestión</title>
    <link rel="stylesheet" href="../css/inventario.css">
</head>
<body>
    <div class="inventario-container">
        <!-- Encabezado -->
        <div class="inventario-header">
            <h1 class="inventario-title">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon">
                    <path d="M3 6H21M3 6V20C3 21.1046 3.89543 22 5 22H19C20.1046 22 21 21.1046 21 20V6M3 6L5 2H19L21 6M16 10C16 12.2091 14.2091 14 12 14C9.79086 14 8 12.2091 8 10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Gestión de Inventario
            </h1>
            <a href="dashboard.php" class="inventario-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon">
                    <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Volver al Panel
            </a>
        </div>

        <!-- Tarjetas de resumen -->
        <div class="inventario-stats">
            <div class="stat-card">
                <div class="stat-value"><?= $totalProductos ?></div>
                <div class="stat-label">Productos Registrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $totalStock ?></div>
                <div class="stat-label">Unidades en Stock</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">$<?= number_format($valorTotal, 2) ?></div>
                <div class="stat-label">Valor Total</div>
            </div>
        </div>

        <!-- Tabla de productos -->
        <table class="inventario-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Stock Disponible</th>
                    <th>Precio Unitario</th>
                    <th>Valor Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['productos'] as $producto): ?>
                <tr>
                    <td><?= htmlspecialchars($producto['nombre']) ?></td>
                    <td><?= $producto['stock'] ?> unidades</td>
                    <td>$<?= number_format($producto['precio'], 2) ?></td>
                    <td class="valor-total">$<?= number_format($producto['stock'] * $producto['precio'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>