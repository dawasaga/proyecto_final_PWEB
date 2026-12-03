<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle = 'Eliminar Tienda';
$activePage = 'tiendas';
$basePath = '../..';

$id = trim((string) ($_GET['id'] ?? $_POST['id_tienda'] ?? ''));
if ($id === '') {
    header('Location: index.php?msg=no_existe');
    exit;
}

$error = null;
$tienda = null;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tienda = $tiendaModel->getById($id);

    if ($tienda === null) {
        header('Location: index.php?msg=no_existe');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirmar'] ?? '') === '1') {
        $tiendaModel->delete($id);
        header('Location: index.php?msg=eliminado');
        exit;
    }
} catch (Throwable $e) {
    $error = 'No se pudo eliminar la tienda.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-2">Eliminar Tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $basePath ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Eliminar Tienda</li>
</ol>

<?php if ($error !== null): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="card border-danger mb-4">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-exclamation-triangle me-1"></i> Confirmar Eliminación
    </div>
    <div class="card-body">
        <p class="lead">¿Estás seguro de que deseas eliminar la siguiente tienda? Esta acción no se puede deshacer.</p>
        <dl class="row">
            <dt class="col-sm-3">ID Tienda</dt>
            <dd class="col-sm-9"><code><?= htmlspecialchars((string) $tienda['id_tienda'], ENT_QUOTES, 'UTF-8') ?></code></dd>

            <dt class="col-sm-3">Nombre</dt>
            <dd class="col-sm-9"><?= htmlspecialchars((string) $tienda['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?></dd>

            <dt class="col-sm-3">Dirección</dt>
            <dd class="col-sm-9"><?= htmlspecialchars((string) $tienda['direcc_tienda'], ENT_QUOTES, 'UTF-8') ?></dd>

            <dt class="col-sm-3">Ubicación</dt>
            <dd class="col-sm-9">
                <?= htmlspecialchars((string) $tienda['ciudad'], ENT_QUOTES, 'UTF-8') ?>,
                <?= htmlspecialchars((string) $tienda['estado'], ENT_QUOTES, 'UTF-8') ?>,
                <?= htmlspecialchars((string) $tienda['pais'], ENT_QUOTES, 'UTF-8') ?>
                (<?= htmlspecialchars((string) $tienda['cod_postal'], ENT_QUOTES, 'UTF-8') ?>)
            </dd>

            <dt class="col-sm-3">Términos</dt>
            <dd class="col-sm-9"><?= htmlspecialchars((string) $tienda['terminos'], ENT_QUOTES, 'UTF-8') ?></dd>
        </dl>

        <form method="post" action="eliminar.php?id=<?= urlencode($id) ?>" class="d-flex gap-2 mt-4">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" name="confirmar" value="1" />
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-1"></i> Confirmar Eliminación
            </button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
