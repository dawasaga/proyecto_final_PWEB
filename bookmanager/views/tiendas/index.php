<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle = 'Tiendas';
$activePage = 'tiendas';
$basePath = '../..';

$errorDb = null;
$tiendas = [];

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tiendas = $tiendaModel->getAll();
} catch (Throwable $e) {
    $errorDb = 'Ocurrió un error al consultar las tiendas.';
}

$mensajes = [
    'creado'     => 'Tienda registrada correctamente.',
    'editado'    => 'Tienda actualizada correctamente.',
    'eliminado'  => 'Tienda eliminada correctamente.',
    'no_existe'  => 'La tienda solicitada no existe.',
];
$msgKey = $_GET['msg'] ?? '';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mt-2 mb-0">Tiendas</h1>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/index.php">Inicio</a></li>
            <li class="breadcrumb-item active">Tiendas</li>
        </ol>
    </div>
    <a href="crear.php" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Nueva Tienda
    </a>
</div>

<?php if ($msgKey !== '' && isset($mensajes[$msgKey])): ?>
    <div class="alert alert-<?= $msgKey === 'no_existe' ? 'warning' : 'success' ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($mensajes[$msgKey], ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<?php if ($errorDb !== null): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($errorDb, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-store me-1"></i> Listado de Tiendas (<?= count($tiendas) ?>)
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Código Postal</th>
                        <th>Términos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tiendas)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No hay tiendas registradas.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tiendas as $t): ?>
                            <tr>
                                <td><code><?= htmlspecialchars((string) $t['id_tienda'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td><?= htmlspecialchars((string) $t['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $t['direcc_tienda'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $t['ciudad'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $t['estado'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $t['pais'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $t['cod_postal'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $t['terminos'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= urlencode((string) $t['id_tienda']) ?>" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode((string) $t['id_tienda']) ?>" class="btn btn-sm btn-danger" title="Eliminar">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
