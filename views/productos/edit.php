<?php /* se incluye desde admin/productos_edit.php que ya trae header/footer */ ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Editar producto</h1>
</div>

<form action="/admin/productos_update.php?id=<?= (int)$producto['id'] ?>" method="POST" enctype="multipart/form-data" autocomplete="off">
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label>Nombre</label>
        <input class="form-control" type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label>Cantidad</label>
        <input class="form-control" type="number" min="0" name="cantidad" value="<?= (int)$producto['cantidad'] ?>" required>
      </div>
    </div>
    <div class="col-md-12">
      <div class="form-group">
        <label>Descripción</label>
        <textarea class="form-control" name="descripcion" rows="3" required><?= htmlspecialchars($producto['descripcion']) ?></textarea>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label>Precio Normal</label>
        <input class="form-control" type="number" step="0.01" name="p_normal" value="<?= (float)$producto['precio_normal'] ?>" required>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label>Precio Rebajado</label>
        <input class="form-control" type="number" step="0.01" name="p_rebajado" value="<?= (float)$producto['precio_rebajado'] ?>" required>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label>Categoria</label>
        <select class="form-control" name="categoria" required>
          <?php foreach ($categorias as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>" <?= $cat['id']==$producto['id_categoria']?'selected':'' ?>>
              <?= htmlspecialchars($cat['categoria']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label>Foto (deja vacío para conservar)</label>
        <input type="file" class="form-control" name="foto" accept="image/*">
        <?php if (!empty($producto['imagen'])): ?>
          <small>Actual: <img src="/assets/img/<?= htmlspecialchars($producto['imagen']) ?>" width="60"></small>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <button class="btn btn-primary">Guardar cambios</button>
  <a class="btn btn-secondary" href="/admin/productos.php">Cancelar</a>
</form>
