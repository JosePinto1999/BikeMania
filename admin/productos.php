<?php
require_once __DIR__ . '/../config/auth.php';
require_login();

require_once __DIR__ . '/../controllers/ProductoController.php';

// (Opcional) tu header del admin:
include __DIR__ . '/includes/header.php';

$controller = new ProductoController();
$controller->index();

// (Opcional) tu footer del admin:
include __DIR__ . '/includes/footer.php';