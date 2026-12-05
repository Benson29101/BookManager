<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$basePath = '../..'; $currentPage = 'titulos'; $pageTitle = 'Editar Título';
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Titulo.php';

$modelo = new Titulo((new Database())->getConnection());
$publicadores = $modelo->getPublicadores();
$tiposValidos = ['business','mod_cook','popular_comp','psychology','trad_cook','UNDECIDED'];

$id = $_GET['id'] ?? $_POST['id_titulo'] ?? null;
if (!$id) { header('Location: index.php'); exit; }
$titulo = $modelo->getById($id);
if (!$titulo) { header('Location: index.php'); exit; }

$errores = []; $datos = $titulo;
$datos['fecha_pub'] = substr((string)$titulo['fecha_pub'], 0, 10);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['titulo','tipo','id_pub','precio','avance','total_ventas','notas','fecha_pub','contrato'] as $k) $datos[$k] = trim($_POST[$k] ?? '');
    if ($datos['titulo'] === '') $errores[] = 'El título no puede estar vacío.';
    if ($datos['precio'] !== '' && (!is_numeric($datos['precio']) || (float)$datos['precio'] < 0)) $errores[] = 'El precio debe ser ≥ 0.';

    if (empty($errores)) {
        $modelo->update($id, $datos);
        $_SESSION['flash'] = ['type'=>'success','message'=>'[>] Título actualizado.'];
        header('Location: index.php'); exit;
    }
}
include __DIR__ . '/../../includes/header.php';
?>
<h2 class="mb-3"><i class="bi bi-pencil-square"></i> Editar Título</h2>
<?php if ($errores): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="card p-4">
    <form method="POST" class="row g-3">
        <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($titulo['id_titulo']) ?>">
        <div class="col-md-3">
            <label class="form-label">ID Título</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($titulo['id_titulo']) ?>" readonly>
        </div>
        <div class="col-md-9">
            <label class="form-label">Título *</label>
            <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($datos['titulo']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tipo *</label>
            <select name="tipo" class="form-select" required>
                <?php foreach ($tiposValidos as $tp): ?><option value="<?= $tp ?>" <?= $datos['tipo']===$tp?'selected':'' ?>><?= $tp ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Publicador *</label>
            <select name="id_pub" class="form-select" required>
                <?php foreach ($publicadores as $p): ?>
                    <option value="<?= htmlspecialchars($p['id_pub']) ?>" <?= $datos['id_pub']===$p['id_pub']?'selected':'' ?>><?= htmlspecialchars($p['nombre_pub']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Fecha Publicación *</label>
            <input type="date" name="fecha_pub" class="form-control" value="<?= htmlspecialchars($datos['fecha_pub']) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= htmlspecialchars((string)($datos['precio'] ?? '')) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Avance</label>
            <input type="number" step="0.01" min="0" name="avance" class="form-control" value="<?= htmlspecialchars((string)($datos['avance'] ?? '')) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Total Ventas</label>
            <input type="number" min="0" name="total_ventas" class="form-control" value="<?= htmlspecialchars((string)($datos['total_ventas'] ?? '')) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Contrato</label>
            <select name="contrato" class="form-select">
                <option value="1" <?= $datos['contrato']==='1'?'selected':'' ?>>Sí (1)</option>
                <option value="0" <?= $datos['contrato']==='0'?'selected':'' ?>>No (0)</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Notas</label>
            <textarea name="notas" rows="3" class="form-control" maxlength="255"><?= htmlspecialchars($datos['notas']) ?></textarea>
        </div>
        <div class="col-12 mt-4">
            <button class="btn btn-success"><i class="bi bi-save"></i> Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>