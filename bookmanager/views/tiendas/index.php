<?php
$basePath = '../..'; $currentPage = 'tiendas'; $pageTitle = 'Tiendas';
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Tienda.php';

$modelo = new Tienda((new Database())->getConnection());
$tiendas = $modelo->getAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-shop"></i> Tiendas</h2>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nueva Tienda</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>ID</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th>
                    <th>Estado</th><th>País</th><th>CP</th><th>Términos</th><th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiendas as $t): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($t['id_tienda']) ?></code></td>
                        <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                        <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                        <td><?= htmlspecialchars($t['ciudad']) ?></td>
                        <td><?= htmlspecialchars($t['estado']) ?></td>
                        <td><?= htmlspecialchars($t['pais']) ?></td>
                        <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($t['terminos']) ?></span></td>
                        <td class="text-end">
                            <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>