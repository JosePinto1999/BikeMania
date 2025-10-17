<?php
require_once __DIR__ . '/../config/auth.php';
require_login();

require_once __DIR__ . '/../controllers/CategoriaController.php';
$controller = new CategoriaController();
$controller->store(); // redirige a /admin/categorias.php
