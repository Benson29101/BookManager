<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$basePath    = $basePath    ?? '.';
$currentPage = $currentPage ?? '';
$pageTitle   = $pageTitle   ?? 'Panel';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookManager · <?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background-color: #f5f7fa; }
        .sidebar { min-height: 100vh; background-color: #1f2937; position: sticky; top: 0; }
        .sidebar .brand { color:#fff; padding:1rem; border-bottom:1px solid #374151; }
        .sidebar .nav-link { color:#9ca3af; padding:.8rem 1.2rem; border-left:3px solid transparent; }
        .sidebar .nav-link:hover { color:#fff; background-color:#374151; }
        .sidebar .nav-link.active { color:#fff; background-color:#374151; border-left-color:#3b82f6; }
        .card { border:none; box-shadow:0 1px 3px rgba(0,0,0,.08); }
        .table thead th { background:#f3f4f6; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-md-block sidebar p-0">
            <div class="brand">
                <h4 class="mb-0"><i class="bi bi-book-half"></i> BookManager</h4>
            </div>
            <ul class="nav flex-column mt-2">
                <li class="nav-item"><a class="nav-link <?= $currentPage==='home' ? 'active':'' ?>" href="<?= $basePath ?>/index.php"><i class="bi bi-house-door-fill"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage==='tiendas' ? 'active':'' ?>" href="<?= $basePath ?>/views/tiendas/index.php"><i class="bi bi-shop"></i> Tiendas</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage==='titulos' ? 'active':'' ?>" href="<?= $basePath ?>/views/titulos/index.php"><i class="bi bi-journal-bookmark-fill"></i> Títulos</a></li>
            </ul>
        </nav>
        <main class="col-md-10 px-md-4 py-4">
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show">
                    <?= $_SESSION['flash']['message'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>