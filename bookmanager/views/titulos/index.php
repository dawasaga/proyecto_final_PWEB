<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle = 'Títulos';
$activePage = 'titulos';
$basePath = '../..';

$errorDb = null;
$titulos = [];

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $titulos = $tituloModel->getAll();
} catch (Throwable $e) {
    $errorDb = 'Ocurrió un error al consultar los títulos.';
}

$mensajes = [
    'creado'    => 'Título registrado correctamente.',
    'editado'   => 'Título actualizado correctamente.',
    'eliminado' => 'Título eliminado correctamente.',
    'no_existe' => 'El título solicitado no existe.',
];
$msgKey = $_GET['msg'] ?? '';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mt-2 mb-0">Títulos</h1>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= $basePath ?>/index.php">Inicio</a></li>
            <li class="breadcrumb-item active">Títulos</li>
        </ol>
    </div>
    <a href="crear.php" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Nuevo Título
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
        <i class="fas fa-book me-1"></i> Listado de Títulos (<?= count($titulos) ?>)
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Avance</th>
                        <th class="text-end">Ventas</th>
                        <th>Publicación</th>
                        <th>Contrato</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($titulos)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No hay títulos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($titulos as $item): ?>
                            <tr>
                                <td><code><?= htmlspecialchars((string) $item['id_titulo'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars((string) $item['titulo'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <?php if ((string) $item['notas'] !== ''): ?>
                                        <small class="text-muted"><?= htmlspecialchars((string) $item['notas'], ENT_QUOTES, 'UTF-8') ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars((string) $item['tipo'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars((string) ($item['nombre_pub'] ?? $item['id_pub']), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end">
                                    <?= $item['precio'] !== null ? '$' . number_format((float) $item['precio'], 2) : '<span class="text-muted">N/D</span>' ?>
                                </td>
                                <td class="text-end">
                                    <?= $item['avance'] !== null ? '$' . number_format((float) $item['avance'], 2) : '<span class="text-muted">N/D</span>' ?>
                                </td>
                                <td class="text-end">
                                    <?= $item['total_ventas'] !== null ? number_format((int) $item['total_ventas']) : '<span class="text-muted">N/D</span>' ?>
                                </td>
                                <td class="text-nowrap"><?= htmlspecialchars((string) $item['fecha_pub'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ((string) $item['contrato'] === '1'): ?>
                                        <span class="badge bg-success">Sí (1)</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">No (0)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= urlencode((string) $item['id_titulo']) ?>" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode((string) $item['id_titulo']) ?>" class="btn btn-sm btn-danger" title="Eliminar">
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
