<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$basePath = '../..'; $currentPage = 'titulos'; $pageTitle = 'Eliminar Título';
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../models/Titulo.php';

$modelo = new Titulo((new Database())->getConnection());
$id = $_GET['id'] ?? $_POST['id_titulo'] ?? null;
if (!$id) { header('Location: index.php'); exit; }
$titulo = $modelo->getById($id);
if (!$titulo) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modelo->delete($id);
    $_SESSION['flash'] = ['type'=>'success','message'=>'[X] Título eliminado.'];
    header('Location: index.php'); exit;
}
include __DIR__ . '/../../includes/header.php';
?>
<h2 class="mb-3 text-danger"><i class="bi bi-exclamation-triangle"></i> Eliminar Título</h2>
<div class="card p-4">
    <p>¿Eliminar el título <strong><?= htmlspecialchars($titulo['titulo']) ?></strong> (ID: <?= htmlspecialchars($titulo['id_titulo']) ?>)?</p>
    <form method="POST" class="d-flex gap-2">
        <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($titulo['id_titulo']) ?>">
        <button class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>