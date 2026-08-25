<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
  <div>
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a> › Categorías</div>
    <h2>Categorías</h2>
  </div>
  <a href="<?= BASE_URL ?>/categoria/crear" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva Categoría</a>
</div>

<?php if (!empty($_SESSION['flash_error'])): ?>
  <div class="alert alert-error" data-dismiss="6000"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
  <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<form method="GET" action="<?= BASE_URL ?>/categoria" class="stock-search-box">
  <input type="text" name="q" class="search-white" placeholder="Buscar categoría por nombre…"
         value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" autocomplete="off">
</form>

<div class="card">
  <div class="card-header"><h3>Categorías <span class="text-muted" style="font-weight:400">(cada una puede tener muchos productos)</span></h3></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Nombre</th><th>Descripción</th><th>Productos</th><th>Estado</th><th></th></tr>
      </thead>
      <tbody>
        <?php if (!empty($categorias)): ?>
          <?php foreach ($categorias as $c): ?>
          <tr>
            <td><strong><i class="bi bi-tag-fill" style="color:var(--sage-deep)"></i> <?= htmlspecialchars($c['nombrecat']) ?></strong></td>
            <td class="text-secondary"><?= htmlspecialchars($c['descripcion'] ?? '—') ?></td>
            <td><span class="badge badge-green"><?= $c['total_productos'] ?></span></td>
            <td>
              <?php if ($c['activo']): ?>
                <span class="badge badge-blue">Activa</span>
              <?php else: ?>
                <span class="badge badge-gray">Inactiva</span>
              <?php endif; ?>
            </td>
            <td class="td-actions">
              <a href="<?= BASE_URL ?>/categoria/editar/<?= $c['idcategoria'] ?>" class="btn btn-ghost btn-xs" title="Editar"><i class="bi bi-pencil-fill"></i></a>
              <a href="<?= BASE_URL ?>/categoria/alternar/<?= $c['idcategoria'] ?>" class="btn btn-ghost btn-xs" title="<?= $c['activo'] ? 'Desactivar' : 'Activar' ?>">
                <i class="bi bi-toggle<?= $c['activo'] ? '-on' : '-off' ?>"></i>
              </a>
              <a href="<?= BASE_URL ?>/categoria/eliminar/<?= $c['idcategoria'] ?>" class="btn btn-red btn-xs" title="Eliminar"
                 data-confirm="¿Eliminar la categoría «<?= htmlspecialchars($c['nombrecat']) ?>»? Solo se puede si no tiene productos.">
                <i class="bi bi-trash-fill"></i>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center text-muted" style="padding:24px">No se encontraron categorías</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
