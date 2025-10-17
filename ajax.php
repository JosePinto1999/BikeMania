<?php
require_once __DIR__ . "/config/conexion.php";
header('Content-Type: application/json; charset=utf-8');

if (($_POST['action'] ?? '') !== 'buscar') {
  http_response_code(400);
  echo json_encode(['error' => 'Bad request']);
  exit;
}

$cn = db();

// 1) Normalizar payload a mapa id => qty
$payload = $_POST['data'] ?? [];
if (is_string($payload)) {
  $tmp = json_decode($payload, true);
  if (json_last_error() === JSON_ERROR_NONE) $payload = $tmp;
}

$qtyMap = []; // [id => qty]
if (is_array($payload)) {
  foreach ($payload as $item) {
    if (is_array($item)) {
      $id  = isset($item['id'])  ? (int)$item['id']  : 0;
      $qty = isset($item['qty']) ? (int)$item['qty'] : 1;
      if ($id > 0) $qtyMap[$id] = ($qtyMap[$id] ?? 0) + max(1, $qty);
    } elseif (is_numeric($item)) {
      $id = (int)$item;
      if ($id > 0) $qtyMap[$id] = ($qtyMap[$id] ?? 0) + 1;
    }
  }
}

if (!$qtyMap) { echo json_encode(['datos'=>[], 'total'=>0]); exit; }

// 2) Consultar y calcular subtotales
$stmt  = $cn->prepare("SELECT id, nombre, precio_rebajado FROM productos WHERE id = ?");
$datos = [];
$total = 0.0;

foreach ($qtyMap as $id => $qty) {
  $stmt->bind_param('i', $id);
  $stmt->execute();
  if ($row = $stmt->get_result()->fetch_assoc()) {
    $precio   = (float)$row['precio_rebajado'];
    $subtotal = $precio * $qty;
    $datos[]  = [
      'id'       => (int)$row['id'],
      'nombre'   => $row['nombre'],
      'precio'   => $precio,
      'qty'      => $qty,
      'subtotal' => $subtotal
    ];
    $total += $subtotal;
  }
}

echo json_encode(['datos'=>$datos, 'total'=>$total], JSON_UNESCAPED_UNICODE);
