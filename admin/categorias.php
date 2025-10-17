<?php
require_once __DIR__ . '/../config/auth.php';
require_login();

require_once __DIR__ . '/../controllers/CategoriaController.php';

// Header del admin
include __DIR__ . '/includes/header.php';

$controller = new CategoriaController();
$controller->index();

// Footer del admin
include __DIR__ . '/includes/footer.php';
