<?php
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/CategoriaModel.php';

class CategoriaController {
    private CategoriaModel $categorias;

    public function __construct() {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $this->categorias = new CategoriaModel();
    }

    public function index(): void {
        $title = 'Categorias';
        $listado = $this->categorias->all();
        require __DIR__ . '/../views/categorias/index.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->back(); }
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') { $this->back(); }

        $this->categorias->create($nombre);
        header('Location: /admin/categorias.php'); exit;
    }

    public function destroy(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { $this->back(); }

        $this->categorias->delete($id);
        header('Location: /bikeMania/admin/categorias.php'); exit;
    }

    private function back(): void {
        header('Location: /bikeMania/admin/categorias.php'); exit;
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { header('Location: /admin/categorias.php'); exit; }
        $categoria = $this->categorias->find($id);
        if (!$categoria) { header('Location: /admin/categorias.php'); exit; }
        $title = 'Editar categoría';
        require __DIR__ . '/../views/categorias/edit.php';
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/categorias.php'); exit; }
        $id = (int)($_GET['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        if ($id<=0 || $nombre==='') { header('Location: /admin/categorias.php'); exit; }
        $this->categorias->update($id, $nombre);
        header('Location: /admin/categorias.php'); exit;
}

}
