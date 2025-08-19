<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestor de Negocio</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="dashboard-moderno">
    <!-- Barra lateral -->
    <aside class="sidebar">
        <h2>Menú</h2>
        <nav>
            <a href="productos.php" class="menu-item active">
                <h2>📦 Productos</h2>
            </a>
            <a href="inventario.php" class="menu-item">
                <h2>📊 Inventario</h2>
            </a>
            <a href="compras.php" class="menu-item">
                <h2>🏷️ Compras</h2>
            </a>
            <a href="ventas.php" class="menu-item">
                <h2>🛒 Ventas</h2>
            </a>
        </nav>
    </aside>

    <!-- Contenido principal -->
    <main class="main-content">
        <!-- Encabezado -->
        <header class="dashboard-header">
            <h1 class="dashboard-title">Bienvenido, <?php echo $_SESSION['usuario']; ?> 👋</h1>
            <div class="user-profile">
                <a href="../logout.php" class="btn btn-outline">Cerrar sesión</a>
            </div>
        </header>

        <!-- Mensaje destacado -->
        <div class="form-card">
            <h3>¿Te gustó esta demo? La versión final de la aplicación te permite hacer muchísimo más.
                Descubre todas las funciones y herramientas que ofrece accediendo aquí</h3>
            <a href="#" class="btn btn-primary">Más información</a>
        </div>

        <!-- Tarjetas de métricas
        <section class="metrics-grid">
            <div class="metric-card">
                <h2 class="metric-title">Productos</h2>
                <p class="metric-value">Gestiona tu catálogo</p>
                <a href="productos.php" class="btn btn-outline">Acceder</a>
            </div>

            <div class="metric-card">
                <h2 class="metric-title">Inventario</h2>
                <p class="metric-value">Control de stock</p>
                <a href="inventario.php" class="btn btn-outline">Acceder</a>
            </div>

            <div class="metric-card">
                <h2 class="metric-title">Compras</h2>
                <p class="metric-value">Registro de entradas</p>
                <a href="compras.php" class="btn btn-outline">Acceder</a>
            </div>

            <div class="metric-card">
                <h2 class="metric-title">Ventas</h2>
                <p class="metric-value">Registro de ventas</p>
                <a href="ventas.php" class="btn btn-outline">Acceder</a>
            </div>
        </section> -->
    </main>
</body>

</html>