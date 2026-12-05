<?php
$basePath    = '.';
$currentPage = 'home';
$pageTitle   = 'Inicio';

require __DIR__ . '/config/database.php';
require __DIR__ . '/models/Tienda.php';
require __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$totalTiendas = count((new Tienda($db))->getAll());
$totalTitulos = count((new Titulo($db))->getAll());

include __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Bienvenido a BookManager</h2>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-4">
            <h6 class="text-muted text-uppercase">Tiendas</h6>
            <h1 class="display-5 mb-0"><?= $totalTiendas ?></h1>
            <a href="views/tiendas/index.php" class="btn btn-outline-primary mt-3">Gestionar tiendas</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h6 class="text-muted text-uppercase">Títulos</h6>
            <h1 class="display-5 mb-0"><?= $totalTitulos ?></h1>
            <a href="views/titulos/index.php" class="btn btn-outline-success mt-3">Gestionar títulos</a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>