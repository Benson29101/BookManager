<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$basePath = '../..'; $currentPage = 'tiendas'; $pageTitle = 'Editar Tienda';
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Tienda.php';

$modelo = new Tienda((new Database())->getConnection());
$id = $_GET['id'] ?? $_POST['id_tienda'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

$tienda = $modelo->getById($id);
if (!$tienda) { header('Location: index.php'); exit; }

$errores = []; $datos = $tienda;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nombre_tienda','direcc_tienda','ciudad','estado','pais','cod_postal','terminos'] as $k) {
        $datos[$k] = trim($_POST[$k] ?? '');
    }
    if ($datos['nombre_tienda'] === '') $errores[] = 'El nombre no puede estar vacío.';
    if ($datos['cod_postal'] !== '' && !preg_match('/^\d{5}$/', $datos['cod_postal'])) $errores[] = 'El CP debe tener 5 dígitos.';

    if (empty($errores)) {
        $modelo->update($id, $datos);
        $_SESSION['flash'] = ['type'=>'success','message'=>'[>] Tienda actualizada.'];
        header('Location: index.php'); exit;
    }
}
include __DIR__ . '/../../includes/header.php';
?>
<h2 class="mb-3"><i class="bi bi-pencil-square"></i> Editar Tienda</h2>
<?php if ($errores): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="card p-4">
    <form method="POST" class="row g-3">
        <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($tienda['id_tienda']) ?>">
        <div class="col-md-3">
            <label class="form-label">ID Tienda</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($tienda['id_tienda']) ?>" readonly>
        </div>
        <div class="col-md-9">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre_tienda" class="form-control" value="<?= htmlspecialchars($datos['nombre_tienda']) ?>" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Dirección</label>
            <input type="text" name="direcc_tienda" class="form-control" value="<?= htmlspecialchars($datos['direcc_tienda']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Ciudad</label>
            <input type="text" name="ciudad" class="form-control" value="<?= htmlspecialchars($datos['ciudad']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Estado</label>
            <input type="text" name="estado" maxlength="2" class="form-control" value="<?= htmlspecialchars($datos['estado']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">País</label>
            <input type="text" name="pais" maxlength="3" class="form-control" value="<?= htmlspecialchars($datos['pais']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Código Postal</label>
            <input type="text" name="cod_postal" maxlength="5" class="form-control" value="<?= htmlspecialchars($datos['cod_postal']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Términos</label>
            <select name="terminos" class="form-select">
                <option value="Net 30" <?= $datos['terminos']==='Net 30'?'selected':'' ?>>Net 30</option>
                <option value="Net 60" <?= $datos['terminos']==='Net 60'?'selected':'' ?>>Net 60</option>
            </select>
        </div>
        <div class="col-12 mt-4">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>