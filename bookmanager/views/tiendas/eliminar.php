<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$basePath = '../..'; $currentPage = 'tiendas'; $pageTitle = 'Eliminar Tienda';
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Tienda.php';

$modelo = new Tienda((new Database())->getConnection());
$id = $_GET['id'] ?? $_POST['id_tienda'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

$tienda = $modelo->getById($id);
if (!$tienda) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modelo->delete($id);
    $_SESSION['flash'] = ['type'=>'success','message'=>'[X] Tienda eliminada.'];
    header('Location: index.php'); exit;
}
include __DIR__ . '/../../includes/header.php';
?>
<h2 class="mb-3 text-danger"><i class="bi bi-exclamation-triangle"></i> Eliminar Tienda</h2>
<div class="card p-4">
    <p>¿Eliminar la tienda <strong><?= htmlspecialchars($tienda['nombre_tienda']) ?></strong> (ID: <?= htmlspecialchars($tienda['id_tienda']) ?>)?</p>
    <form method="POST" class="d-flex gap-2">
        <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($tienda['id_tienda']) ?>">
        <button class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>