<?php
require_once __DIR__ . '/../config/auth.php'; require_login();
require_once __DIR__ . '/../controllers/ProductoController.php';
include __DIR__ . '/includes/header.php';
$controller = new ProductoController();
$controller->edit();
include __DIR__ . '/includes/footer.php';
