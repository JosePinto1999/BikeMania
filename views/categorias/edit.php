<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Editar categoría</h1>
</div>

<form action="/admin/categorias_update.php?id=<?= (int)$categoria['id'] ?>" method="POST" autocomplete="off">
  <div class="form-group">
    <label>Nombre</label>
    <input class="form-control" type="text" name="nombre" value="<?= htmlspecialchars($categoria['categoria']) ?>" required>
  </div>
  <button class="btn btn-primary">Guardar cambios</button>
  <a class="btn btn-secondary" href="/admin/categorias.php">Cancelar</a>
</form>
