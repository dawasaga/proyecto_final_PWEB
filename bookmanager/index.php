<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$pageTitle = 'Inicio';
$activePage = 'inicio';
$basePath = '.';

$totalTiendas = 0;
$totalTitulos = 0;
$totalPublicadores = 0;
$errorDb = null;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tituloModel = new Titulo($db);

    $totalTiendas = count($tiendaModel->getAll());
    $totalTitulos = count($tituloModel->getAll());
    $totalPublicadores = count($tituloModel->getPublicadores());
} catch (Throwable $e) {
    $errorDb = 'No se pudo cargar el resumen de la base de datos.';
}

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="mt-2">Panel de Control — BookManager</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Inicio</li>
</ol>

<?php if ($errorDb !== null): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($errorDb, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Módulo Tiendas</div>
                    <div class="fs-2 fw-bold"><?= $totalTiendas ?></div>
                </div>
                <i class="fas fa-store fa-2x opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/tiendas/index.php">Administrar Tiendas</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Módulo Títulos</div>
                    <div class="fs-2 fw-bold"><?= $totalTitulos ?></div>
                </div>
                <i class="fas fa-book fa-2x opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/titulos/index.php">Administrar Títulos</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-12">
        <div class="card bg-dark text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50">Editoriales disponibles</div>
                    <div class="fs-2 fw-bold"><?= $totalPublicadores ?></div>
                </div>
                <i class="fas fa-building fa-2x opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/titulos/crear.php">Registrar Nuevo Título</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-info-circle me-1"></i> Accesos Rápidos
    </div>
    <div class="card-body">
        <p class="mb-3">
            Bienvenido a <strong>BookManager</strong>, sistema de gestión de librería desarrollado con PHP 8,
            Programación Orientada a Objetos (POO), PDO y MySQL sobre Bootstrap 5.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="views/tiendas/index.php" class="btn btn-outline-primary">
                <i class="fas fa-store me-1"></i> Ver Tiendas
            </a>
            <a href="views/tiendas/crear.php" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Nueva Tienda
            </a>
            <a href="views/titulos/index.php" class="btn btn-outline-success">
                <i class="fas fa-book me-1"></i> Ver Títulos
            </a>
            <a href="views/titulos/crear.php" class="btn btn-success">
                <i class="fas fa-plus me-1"></i> Nuevo Título
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
