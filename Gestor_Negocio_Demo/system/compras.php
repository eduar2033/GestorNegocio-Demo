<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Inicializar historial de compras
if (!isset($_SESSION['compras'])) {
    $_SESSION['compras'] = [];
}

// Procesar compra
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comprar'])) {
    $i = (int)$_POST['producto'];
    $cantidad = (int)$_POST['cantidad'];

    if (isset($_SESSION['productos'][$i]) && $cantidad > 0) {
        $_SESSION['productos'][$i]['stock'] += $cantidad;

        $_SESSION['compras'][] = [
            'nombre'   => $_SESSION['productos'][$i]['nombre'],
            'cantidad' => $cantidad,
            'precio'   => $_SESSION['productos'][$i]['precio'],
            'total'    => $cantidad * $_SESSION['productos'][$i]['precio']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Compras - Gestor de Negocio</title>
  <link rel="stylesheet" href="../css/dashboard.css"> <!-- Mismo CSS para consistencia -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/compras.css"> <!-- CSS específico para compras -->
</head>
<body class="compras-moderno">
  <div class="container">
    <header class="header">
      <h1>🏷️ Compras</h1>
      <a href="dashboard.php" class="btn btn-outline">⬅ Volver al Dashboard</a>
    </header>

    <section class="form-section">
      <h2>Registrar nueva compra</h2>
      <form method="post" class="compra-form">
        <div class="form-group">
          <label>Producto</label>
          <select name="producto" class="form-control" required>
            <?php foreach ($_SESSION['productos'] as $i => $p): ?>
              <option value="<?= $i ?>"><?= htmlspecialchars($p['nombre']) ?> (Stock: <?= $p['stock'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="form-group">
          <label>Cantidad</label>
          <input type="number" name="cantidad" class="form-control" placeholder="Cantidad" min="1" required>
        </div>
        
        <button type="submit" name="comprar" class="btn btn-primary">Registrar Compra</button>
      </form>
    </section>

    <section class="historial-section">
      <h2>Historial de compras</h2>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Cantidad</th>
              <th>Precio Unitario</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $totalCompras = 0;
            foreach ($_SESSION['compras'] as $c): 
                $totalCompras += $c['total'];
            ?>
              <tr>
                <td><?= htmlspecialchars($c['nombre']) ?></td>
                <td><?= $c['cantidad'] ?></td>
                <td>$<?= number_format($c['precio'], 2) ?></td>
                <td>$<?= number_format($c['total'], 2) ?></td>
              </tr>
            <?php endforeach; ?>
            <tr class="total-row">
              <td colspan="3"><strong>Total compras</strong></td>
              <td><strong>$<?= number_format($totalCompras, 2) ?></strong></td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</body>
</html>