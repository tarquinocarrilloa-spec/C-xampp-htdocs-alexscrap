<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › <a href="<?= BASE_URL ?>/categoria">Categorías</a> › Nueva</div>
    <h2>Nueva Categoría</h2>
  </div>
</div>

<div class="card" style="max-width:560px">
  <div class="card-body">
    <form method="POST" action="<?= BASE_URL ?>/categoria/guardar" data-validate>
      <div class="form-group">
        <label for="nombrecat">Nombre de la categoría</label>
        <input type="text" class="form-control" id="nombrecat" name="nombrecat" required
               placeholder="Ej: Cuadernos y Libretas">
      </div>
      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"
                  placeholder="Breve descripción de qué agrupa esta categoría"></textarea>
      </div>
      <div class="flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar</button>
        <a href="<?= BASE_URL ?>/categoria" class="btn btn-ghost">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
