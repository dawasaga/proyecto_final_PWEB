<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle = 'Eliminar Título';
$activePage = 'titulos';
$basePath = '../..';

$id = trim((string) ($_GET['id'] ?? $_POST['id_titulo'] ?? ''));
if ($id === '') {
    header('Location: index.php?msg=no_existe');
    exit;
}

$error = null;
$titulo = null;

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $titulo = $tituloModel->getById($id);

    if ($titulo === null) {
        header('Location: index.php?msg=no_existe');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirmar'] ?? '') === '1') {
        $tituloModel->delete($id);
        header('Location: index.php?msg=eliminado');
        exit;
    }
} catch (Throwable $e) {
    $error = 'No se pudo eliminar el título.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-2">Eliminar Título</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $basePath ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Eliminar Título</li>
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
        <p class="lead">¿Estás seguro de que deseas eliminar el siguiente título? Esta acción no se puede deshacer.</p>
        <dl class="row">
            <dt class="col-sm-3">ID Título</dt>
            <dd class="col-sm-9"><code><?= htmlspecialchars((string) $titulo['id_titulo'], ENT_QUOTES, 'UTF-8') ?></code></dd>

            <dt class="col-sm-3">Título</dt>
            <dd class="col-sm-9"><?= htmlspecialchars((string) $titulo['titulo'], ENT_QUOTES, 'UTF-8') ?></dd>

            <dt class="col-sm-3">Tipo</dt>
            <dd class="col-sm-9"><?= htmlspecialchars((string) $titulo['tipo'], ENT_QUOTES, 'UTF-8') ?></dd>

            <dt class="col-sm-3">Editorial</dt>
            <dd class="col-sm-9"><?= htmlspecialchars((string) ($titulo['nombre_pub'] ?? $titulo['id_pub']), ENT_QUOTES, 'UTF-8') ?></dd>

            <dt class="col-sm-3">Fecha de Publicación</dt>
            <dd class="col-sm-9"><?= htmlspecialchars((string) $titulo['fecha_pub'], ENT_QUOTES, 'UTF-8') ?></dd>
        </dl>

        <form method="post" action="eliminar.php?id=<?= urlencode($id) ?>" class="d-flex gap-2 mt-4">
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" name="confirmar" value="1" />
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-1"></i> Confirmar Eliminación
            </button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
