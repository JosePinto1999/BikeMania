<?php
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/CategoriaModel.php';

class ProductoController {
    private ProductoModel $productos;
    private CategoriaModel $categorias;

    public function __construct() {
        $this->productos  = new ProductoModel();
        $this->categorias = new CategoriaModel();
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    }

    public function index(): void {
        $title      = 'Productos';
        $listado    = $this->productos->allWithCategory();
        $categorias = $this->categorias->all();
        require __DIR__ . '/../views/productos/index.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?c=productos&a=index'); exit;
        }

        // 1) Sanitizar/validar
        $nombre       = trim($_POST['nombre'] ?? '');
        $cantidad     = (int)($_POST['cantidad'] ?? 0);
        $descripcion  = trim($_POST['descripcion'] ?? '');
        $p_normal     = (float)($_POST['p_normal'] ?? 0);
        $p_rebajado   = (float)($_POST['p_rebajado'] ?? 0);
        $id_categoria = (int)($_POST['categoria'] ?? 0);

        if ($nombre === '' || $descripcion === '' || $cantidad < 0 || $id_categoria <= 0) {
            header('Location: index.php?c=productos&a=index'); exit;
        }

        // 2) Subida de imagen (segura)
        $file = $_FILES['foto'] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            header('Location: index.php?c=productos&a=index'); exit;
        }

        // Validar MIME de imagen
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $permitidos = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
        if (!isset($permitidos[$mime])) {
            header('Location: index.php?c=productos&a=index'); exit;
        }

        // nombre único + conservar extensión por MIME (no por nombre original)
        $ext   = $permitidos[$mime];
        $fname = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest  = __DIR__ . '/../assets/img/' . $fname;  // ruta física
        $destUrl = 'assets/img/' . $fname;              // ruta web si la necesitas

        // 3) Mover archivo
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            header('Location: index.php?c=productos&a=index'); exit;
        }

        // 4) Guardar en BD
        $ok = $this->productos->create([
            'nombre'          => $nombre,
            'descripcion'     => $descripcion,
            'precio_normal'   => $p_normal,
            'precio_rebajado' => $p_rebajado,
            'cantidad'        => $cantidad,
            'imagen'          => $fname,
            'id_categoria'    => $id_categoria
        ]);

        if (!$ok) {
            // si falla, borra archivo subido
            @unlink($dest);
        }

        header('Location: index.php?c=productos&a=index');
        exit;
    }

    public function destroy(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { header('Location: index.php?c=productos&a=index'); exit; }

        $fname = $this->productos->delete($id);
        if ($fname) {
            $path = __DIR__ . '/../assets/img/' . $fname;
            if (is_file($path)) { @unlink($path); }
        }
        header('Location: index.php?c=productos&a=index');
        exit;
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) { header('Location: /admin/productos.php'); exit; }

        $producto   = $this->productos->find($id);
        $categorias = $this->categorias->all();
        if (!$producto) { header('Location: /admin/productos.php'); exit; }

        $title = 'Editar producto';
        require __DIR__ . '/../views/productos/edit.php';
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /admin/productos.php'); exit; }

        $id           = (int)($_GET['id'] ?? 0);
        $nombre       = trim($_POST['nombre'] ?? '');
        $descripcion  = trim($_POST['descripcion'] ?? '');
        $p_normal     = (float)($_POST['p_normal'] ?? 0);
        $p_rebajado   = (float)($_POST['p_rebajado'] ?? 0);
        $cantidad     = (int)($_POST['cantidad'] ?? 0);
        $id_categoria = (int)($_POST['categoria'] ?? 0);

        if ($id<=0 || $nombre==='' || $descripcion==='' || $id_categoria<=0) {
            header('Location: /admin/productos.php'); exit;
        }

        // Manejo de imagen (opcional)
        $newImageName = '';
        if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $_FILES['foto']['tmp_name']);
            finfo_close($finfo);
            $perm = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
            if (isset($perm[$mime])) {
                $ext   = $perm[$mime];
                $newImageName = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $dest  = __DIR__ . '/../assets/img/' . $newImageName;
                move_uploaded_file($_FILES['foto']['tmp_name'], $dest);
                // (opcional) borrar imagen anterior
                $old = $this->productos->find($id);
                if ($old && !empty($old['imagen'])) {
                    $oldPath = __DIR__ . '/../assets/img/' . $old['imagen'];
                    if (is_file($oldPath)) @unlink($oldPath);
                }
            }
        }

        $ok = $this->productos->update([
            'id'              => $id,
            'nombre'          => $nombre,
            'descripcion'     => $descripcion,
            'precio_normal'   => $p_normal,
            'precio_rebajado' => $p_rebajado,
            'cantidad'        => $cantidad,
            'imagen'          => $newImageName,   // vacío => no cambia
            'id_categoria'    => $id_categoria
        ]);

        header('Location: /admin/productos.php'); exit;
    }
}
