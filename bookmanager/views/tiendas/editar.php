<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle = 'Editar Tienda';
$activePage = 'tiendas';
$basePath = '../..';

$id = trim((string) ($_GET['id'] ?? $_POST['id_tienda'] ?? ''));
if ($id === '') {
    header('Location: index.php?msg=no_existe');
    exit;
}

$errores = [];
$valores = [];

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tiendaActual = $tiendaModel->getById($id);

    if ($tiendaActual === null) {
        header('Location: index.php?msg=no_existe');
        exit;
    }

    $valores = $tiendaActual;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $validacion = $tiendaModel->validar($_POST, false);
        $valores = $validacion['datos'];
        $valores['id_tienda'] = $id;
        $errores = $validacion['errores'];

        if (empty($errores)) {
            $tiendaModel->update($id, $valores);
            header('Location: index.php?msg=editado');
            exit;
        }
    }
} catch (Throwable $e) {
    $errores[] = 'No se pudo actualizar la tienda. Verifique los datos e intente nuevamente.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-2">Editar Tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $basePath ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Editar Tienda</li>
</ol>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger" role="alert">
        <strong>Corrige los siguientes errores:</strong>
        <ul class="mb-0 mt-1">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-edit me-1"></i> Modificar Tienda (<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>)
    </div>
    <div class="card-body">
        <form method="post" action="editar.php?id=<?= urlencode($id) ?>" novalidate>
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" />
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="id_tienda_display" class="form-label">ID Tienda</label>
                    <input type="text" class="form-control" id="id_tienda_display"
                           value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" disabled />
                </div>
                <div class="col-md-9">
                    <label for="nombre_tienda" class="form-label">Nombre de la Tienda *</label>
                    <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="40" required
                           value="<?= htmlspecialchars((string) ($valores['nombre_tienda'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-6">
                    <label for="direcc_tienda" class="form-label">Dirección *</label>
                    <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="40" required
                           value="<?= htmlspecialchars((string) ($valores['direcc_tienda'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-6">
                    <label for="ciudad" class="form-label">Ciudad *</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="15" required
                           value="<?= htmlspecialchars((string) ($valores['ciudad'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado *</label>
                    <input type="text" class="form-control" id="estado" name="estado" maxlength="2" required
                           value="<?= htmlspecialchars((string) ($valores['estado'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-3">
                    <label for="pais" class="form-label">País *</label>
                    <input type="text" class="form-control" id="pais" name="pais" maxlength="3" required
                           value="<?= htmlspecialchars((string) ($valores['pais'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-3">
                    <label for="cod_postal" class="form-label">Código Postal *</label>
                    <input type="text" class="form-control" id="cod_postal" name="cod_postal" maxlength="5" required
                           value="<?= htmlspecialchars((string) ($valores['cod_postal'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-3">
                    <label for="terminos" class="form-label">Términos *</label>
                    <input type="text" class="form-control" id="terminos" name="terminos" maxlength="6" required
                           value="<?= htmlspecialchars((string) ($valores['terminos'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i> Actualizar Tienda
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
