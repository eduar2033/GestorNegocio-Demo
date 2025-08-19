<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Inicializar historial de ventas
if (!isset($_SESSION['ventas'])) {
    $_SESSION['ventas'] = [];
}

// Procesar venta
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vender'])) {
    $i = (int)$_POST['producto'];
    $cantidad = (int)$_POST['cantidad'];

    if (isset($_SESSION['productos'][$i])) {
        if ($_SESSION['productos'][$i]['stock'] >= $cantidad && $cantidad > 0) {
            $_SESSION['productos'][$i]['stock'] -= $cantidad;

            $_SESSION['ventas'][] = [
                'nombre'   => $_SESSION['productos'][$i]['nombre'],
                'cantidad' => $cantidad,
                'precio'   => $_SESSION['productos'][$i]['precio'],
                'total'    => $cantidad * $_SESSION['productos'][$i]['precio']
            ];
        } else {
            $error = "Stock insuficiente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ventas</title>
  <link rel="stylesheet" href="../css/ventas.css">
</head>
<body>
  <div class="dashboard">
    <h1>Ventas</h1>
    <a href="dashboard.php" class="btn">⬅ Volver</a>

    <h2>Registrar venta</h2>
    <?php if (!empty($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>
    <form method="post">
      <select name="producto" required>
        <?php foreach ($_SESSION['productos'] as $i => $p): ?>
          <option value="<?= $i ?>"><?= htmlspecialchars($p['nombre']) ?> (Stock: <?= $p['stock'] ?>)</option>
        <?php endforeach; ?>
      </select>
      <input type="number" name="cantidad" placeholder="Cantidad" min="1" required>
      <button type="submit" name="vender" class="btn">Vender</button>
    </form>

    <h2>Historial de ventas</h2>
    <table>
      <tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Total</th></tr>
      <?php 
      $totalVentas = 0;
      foreach ($_SESSION['ventas'] as $v): 
          $totalVentas += $v['total'];
      ?>
        <tr>
          <td><?= htmlspecialchars($v['nombre']) ?></td>
          <td><?= $v['cantidad'] ?></td>
          <td>$<?= number_format($v['precio'], 2) ?></td>
          <td>$<?= number_format($v['total'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr><td colspan="3"><strong>Total ventas</strong></td><td><strong>$<?= number_format($totalVentas, 2) ?></strong></td></tr>
    </table>
  </div>
</body>
</html>
