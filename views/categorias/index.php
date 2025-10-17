<?php // Se incluye desde /admin/categorias.php, que ya carga header/footer ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Categorias</h1>
  <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" id="abrirCategoria">
    <i class="fas fa-plus fa-sm text-white-50"></i> Nuevo
  </a>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="table-responsive">
      <table class="table table-hover table-bordered" style="width:100%;">
        <thead class="thead-dark">
          <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        <?php if (!empty($listado)): ?>
          <?php foreach ($listado as $data): ?>
            <tr>
              <td><?= htmlspecialchars($data['id']) ?></td>
              <td><?= htmlspecialchars($data['categoria']) ?></td>
              <td>
                <a class="btn btn-warning" href="categorias_edit.php?id=<?= (int)$data['id'] ?>">Editar</a>
                <form method="post" action="categorias_destroy.php?id=<?= (int)$data['id'] ?>" class="d-inline eliminar" onsubmit="return confirm('¿Eliminar categoría?');">
                  <button class="btn btn-danger" type="submit">Eliminar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="3" class="text-center">Sin registros</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="categorias" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title" id="title">Nueva Categoria</h5>
        <button class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <form action="/admin/categorias_store.php" method="POST" autocomplete="off">
          <div class="form-group">
            <label for="nombre">Nombre</label>
            <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Categoria" required>
          </div>
          <button class="btn btn-primary" type="submit">Registrar</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('abrirCategoria')?.addEventListener('click', function(e){
  e.preventDefault();
  $('#categorias').modal('show');
});
</script>
