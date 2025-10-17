
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Productos</h1>
  <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" id="abrirProducto">
    <i class="fas fa-plus fa-sm text-white-50"></i> Nuevo
  </a>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="table-responsive">
      <table class="table table-hover table-bordered" style="width:100%;">
        <thead class="thead-dark">
          <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio Normal</th>
            <th>Precio Rebajado</th>
            <th>Cantidad</th>
            <th>Categoria</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($listado)): ?>
            <?php foreach ($listado as $data): ?>
              <tr>
                <td><img class="img-thumbnail" src="assets/img/<?= htmlspecialchars($data['imagen']) ?>" width="50" alt=""></td>
                <td><?= htmlspecialchars($data['nombre']) ?></td>
                <td><?= htmlspecialchars($data['descripcion']) ?></td>
                <td><?= htmlspecialchars($data['precio_normal']) ?></td>
                <td><?= htmlspecialchars($data['precio_rebajado']) ?></td>
                <td><?= htmlspecialchars($data['cantidad']) ?></td>
                <td><?= htmlspecialchars($data['categoria']) ?></td>
                <td>
                  <a class="btn btn-warning" href="productos_edit.php?id=<?= (int)$data['id'] ?>">Editar</a>
                  <form method="post" action="productos_destroy.php?id=<?= (int)$data['id'] ?>" class="d-inline eliminar" onsubmit="return confirm('¿Eliminar producto?');">
                    <button class="btn btn-danger" type="submit">Eliminar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center">Sin registros</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="productos" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title" id="title">Nuevo Producto</h5>
        <button class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <form action="index.php?c=productos&a=store" method="POST" enctype="multipart/form-data" autocomplete="off">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="nombre">Nombre</label>
                <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Nombre" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="cantidad">Cantidad</label>
                <input id="cantidad" class="form-control" type="number" min="0" name="cantidad" placeholder="Cantidad" required>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" class="form-control" name="descripcion" placeholder="Descripción" rows="3" required></textarea>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="p_normal">Precio Normal</label>
                <input id="p_normal" class="form-control" type="number" step="0.01" name="p_normal" placeholder="Precio Normal" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="p_rebajado">Precio Rebajado</label>
                <input id="p_rebajado" class="form-control" type="number" step="0.01" name="p_rebajado" placeholder="Precio Rebajado" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="categoria">Categoria</label>
                <select id="categoria" class="form-control" name="categoria" required>
                  <?php foreach ($categorias as $cat): ?>
                    <option value="<?= (int)$cat['id']; ?>"><?= htmlspecialchars($cat['categoria']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="imagen">Foto</label>
                <input type="file" class="form-control" name="foto" accept="image/*" required>
              </div>
            </div>
          </div>
          <button class="btn btn-primary" type="submit">Registrar</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('abrirProducto')?.addEventListener('click', function(e){
  e.preventDefault();
  $('#productos').modal('show');
});
</script>
