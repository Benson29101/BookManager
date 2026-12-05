<?php
$basePath = '../..'; $currentPage = 'titulos'; $pageTitle = 'Títulos';
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Titulo.php';

$modelo = new Titulo((new Database())->getConnection());
$titulos = $modelo->getAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-journal-bookmark-fill"></i> Títulos</h2>
    <a href="crear.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Nuevo Título</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>ID</th><th>Título</th><th>Tipo</th><th>Publicador</th>
                    <th>Precio</th><th>Ventas</th><th>Fecha</th><th>Contrato</th><th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($titulos as $t): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($t['id_titulo']) ?></code></td>
                        <td><?= htmlspecialchars($t['titulo']) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($t['tipo']) ?></span></td>
                        <td><?= htmlspecialchars($t['nombre_pub'] ?? $t['id_pub']) ?></td>
                        <td><?= $t['precio'] !== null ? '$'.number_format((float)$t['precio'],2) : '—' ?></td>
                        <td><?= $t['total_ventas'] !== null ? number_format((int)$t['total_ventas']) : '—' ?></td>
                        <td><?= htmlspecialchars(substr($t['fecha_pub'], 0, 10)) ?></td>
                        <td><?= $t['contrato'] === '1' ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-secondary">No</span>' ?></td>
                        <td class="text-end">
                            <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>