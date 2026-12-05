<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$basePath = '../..'; $currentPage = 'tiendas'; $pageTitle = 'Nueva Tienda';
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Tienda.php';

$modelo = new Tienda((new Database())->getConnection());
$errores = [];
$datos = ['id_tienda'=>'', 'nombre_tienda'=>'', 'direcc_tienda'=>'', 'ciudad'=>'', 'estado'=>'', 'pais'=>'USA', 'cod_postal'=>'', 'terminos'=>'Net 30'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($datos as $k => $_) $datos[$k] = trim($_POST[$k] ?? '');
    
    if ($datos['id_tienda'] === '') $errores[] = 'El ID es obligatorio.';
    if (strlen($datos['id_tienda']) > 4) $errores[] = 'El ID no puede superar 4 caracteres.';
    if ($datos['nombre_tienda'] === '') $errores[] = 'El nombre no puede estar vacío.';
    if ($datos['cod_postal'] !== '' && !preg_match('/^\d{5}$/', $datos['cod_postal'])) $errores[] = 'El código postal debe tener 5 dígitos.';

    if (empty($errores)) {
        try {
            $modelo->create($datos);
            $_SESSION['flash'] = ['type'=>'success','message'=>'[+] Tienda creada correctamente.'];
            header('Location: index.php'); exit;
        } catch (PDOException $e) {
            $errores[] = 'Error al crear: El ID ya existe o los datos son inválidos. (' . $e->getMessage() . ')';
        }
    }
}
include __DIR__ . '/../../includes/header.php';
?>
<h2 class="mb-3"><i class="bi bi-plus-circle"></i> Nueva Tienda</h2>
<?php if ($errores): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="card p-4">
    <form method="POST" class="row g-3">
        <div class="col-md-3">
            <label class="form-label">ID Tienda *</label>
            <input type="text" name="id_tienda" maxlength="4" class="form-control" value="<?= htmlspecialchars($datos['id_tienda']) ?>" placeholder="Ej: 9999" required>
        </div>
        <div class="col-md-9">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre_tienda" class="form-control" value="<?= htmlspecialchars($datos['nombre_tienda']) ?>" placeholder="Ej: Librería Central" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Dirección</label>
            <input type="text" name="direcc_tienda" class="form-control" value="<?= htmlspecialchars($datos['direcc_tienda']) ?>" placeholder="Ej: Av. Principal 123">
        </div>
        <div class="col-md-4">
            <label class="form-label">Ciudad</label>
            <input type="text" name="ciudad" class="form-control" value="<?= htmlspecialchars($datos['ciudad']) ?>" placeholder="Ej: Madrid">
        </div>
        <div class="col-md-3">
            <label class="form-label">Estado</label>
            <input type="text" name="estado" maxlength="2" class="form-control" value="<?= htmlspecialchars($datos['estado']) ?>" placeholder="Ej: CA">
        </div>
        <div class="col-md-3">
            <label class="form-label">País</label>
            <input type="text" name="pais" maxlength="3" class="form-control" value="<?= htmlspecialchars($datos['pais']) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Código Postal</label>
            <input type="text" name="cod_postal" maxlength="5" class="form-control" value="<?= htmlspecialchars($datos['cod_postal']) ?>" placeholder="Ej: 12345">
        </div>
        <div class="col-md-3">
            <label class="form-label">Términos</label>
            <select name="terminos" class="form-select">
                <option value="Net 30" <?= $datos['terminos']==='Net 30'?'selected':'' ?>>Net 30</option>
                <option value="Net 60" <?= $datos['terminos']==='Net 60'?'selected':'' ?>>Net 60</option>
            </select>
        </div>
        <div class="col-12 mt-4">
            <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>