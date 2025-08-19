<?php
session_start();
require_once __DIR__ . '/inc/common.php';
require_login();

// Inicializar arreglo en sesión si no existe
if (!isset($_SESSION['productos'])) {
    $_SESSION['productos'] = [];
}

// Normalizar productos
foreach ($_SESSION['productos'] as &$__p) {
    if (!is_array($__p)) { $__p = ['nombre' => (string)$__p, 'stock' => 0, 'precio' => 0]; }
    if (!isset($__p['precio'])) { $__p['precio'] = 0; }
    if (!isset($__p['stock']))  { $__p['stock'] = 0; }
}
unset($__p);

// Límite de la demo
$mensaje = "";

// Agregar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $precio = isset($_POST['precio']) ? floatval($_POST['precio']) : 0;
    if (count($_SESSION['productos']) >= LIMITE_PRODUCTOS) {
        $mensaje = "⚠️ Demo limitada: máximo ".LIMITE_PRODUCTOS." productos.";
    } else {
        $nombre  = trim($_POST['nombre'] ?? "");
        $precio  = floatval($_POST['precio'] ?? 0);
        $stock   = intval($_POST['stock'] ?? 0);
        if ($nombre !== "" && $precio >= 0 && $stock >= 0) {
            $_SESSION['productos'][] = [
                'nombre' => htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'),
                'precio' => $precio,
                'stock'  => $stock
            ];
        }
    }
}

// Eliminar
if (isset($_GET['eliminar'])) {
    $i = intval($_GET['eliminar']);
    if (isset($_SESSION['productos'][$i])) {
        unset($_SESSION['productos'][$i]);
        $_SESSION['productos'] = array_values($_SESSION['productos']);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="../css/productos.css">
</head>
<body>
    <div class="productos-container">
        <!-- Encabezado -->
        <div class="productos-header">
            <h1 class="productos-title">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon">
                    <path d="M20 7H4V5H20V7ZM20 9V19H4V9H20ZM12 11H15V15H12V11Z" fill="currentColor"/>
                </svg>
                Gestión de Productos
            </h1>
            <a href="dashboard.php" class="inventario-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon">
                    <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Volver al Panel
            </a>
        </div>

        <!-- Mensajes -->
        <?php if ($mensaje): ?>
            <div class="productos-alert">
                <?= $mensaje ?>
            </div>
        <?php endif; ?>

        <!-- Formulario -->
        <form method="post" class="productos-form">
            <div class="productos-form-grid">
                <input type="text" name="nombre" placeholder="Nombre del producto" required>
                <input type="number" step="0.01" name="precio" placeholder="Precio unitario" required>
                <input type="number" name="stock" placeholder="Cantidad en stock" required>
            </div>
            <button type="submit" name="agregar" class="productos-submit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon">
                    <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Agregar Producto
            </button>
        </form>

        <!-- Tabla de productos -->
        <table class="inventario-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($_SESSION['productos'])): ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">No hay productos registrados</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($_SESSION['productos'] as $i => $p): ?>
                        <tr>
                            <td><?= $p['nombre'] ?></td>
                            <td>$<?= number_format($p['precio'], 2) ?></td>
                            <td><?= $p['stock'] ?> unidades</td>
                            <td>
                                <a href="?eliminar=<?= $i ?>" class="btn-delete" onclick="return confirm('¿Eliminar este producto?');">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon">
                                        <path d="M4 7H20M10 11V17M14 11V17M5 7L6 19C6 20.1046 6.89543 21 8 21H16C17.1046 21 18 20.1046 18 19L19 7M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Nota -->
        <p class="productos-note">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon">
                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12 8V12M12 16H12.01" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Versión demo: máximo <?= LIMITE_PRODUCTOS ?> productos.
        </p>
    </div>
</body>
</html>