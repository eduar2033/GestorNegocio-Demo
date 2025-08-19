<?php
// inc/common.php - helpers compartidos para la demo
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// --- Autenticación simple (demo) ---
function require_login() {
    if (!isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit();
    }
}

// --- Configuración de límites de la demo ---
const LIMITE_PRODUCTOS = 8;
const LIMITE_VENTAS    = 4;
const LIMITE_COMPRAS   = 4;

// --- Inicialización de datos en sesión ---
if (!isset($_SESSION['productos']) || !is_array($_SESSION['productos']) || count($_SESSION['productos']) === 0) {
    // Productos base de ejemplo si no hay ninguno creado
    $_SESSION['productos'] = [
        ['nombre' => 'Cerveza', 'stock' => 10, 'precio' => 0],
        ['nombre' => 'Whisky',  'stock' => 5, 'precio' => 0],
        ['nombre' => 'Vodka',   'stock' => 8, 'precio' => 0],
    ];
}
if (!isset($_SESSION['ventas']))  $_SESSION['ventas']  = [];
if (!isset($_SESSION['compras'])) $_SESSION['compras'] = [];

// --- Utilidades ---
function normalizar_inventario_base() {
    $inventario = [];
    foreach ($_SESSION['productos'] as $p) {
        // Si viniera sin stock, lo normalizamos a 0
        $nombre = isset($p['nombre']) ? $p['nombre'] : 'Producto';
        $stock  = isset($p['stock'])  ? (int)$p['stock'] : 0;
        $inventario[$nombre] = $stock;
    }
    return $inventario;
}

/** Calcula el inventario = base + compras - ventas */
function calcularInventario() {
    $inventario = normalizar_inventario_base();

    foreach ($_SESSION['compras'] as $c) {
        if (!isset($inventario[$c['producto']])) $inventario[$c['producto']] = 0;
        $inventario[$c['producto']] += (int)$c['cantidad'];
    }
    foreach ($_SESSION['ventas'] as $v) {
        if (!isset($inventario[$v['producto']])) $inventario[$v['producto']] = 0;
        $inventario[$v['producto']] -= (int)$v['cantidad'];
    }
    // No dejamos stocks negativos en la vista (solo presentación)
    foreach ($inventario as $k => $val) {
        if ($inventario[$k] < 0) $inventario[$k] = 0;
    }
    return $inventario;
}
