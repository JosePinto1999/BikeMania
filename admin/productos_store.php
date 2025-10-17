<?php
require_once __DIR__ . '/../config/auth.php';
require_login();

require_once __DIR__ . '/../controllers/ProductoController.php';
$controller = new ProductoController();
$controller->store(); // redirige de vuelta
