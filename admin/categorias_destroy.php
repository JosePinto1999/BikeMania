<?php
require_once __DIR__ . '/../config/auth.php';
require_login();

require_once __DIR__ . '/../controllers/CategoriaController.php';
$controller = new CategoriaController();
$controller->destroy(); // redirige a /admin/categorias.php
