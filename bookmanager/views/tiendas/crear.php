<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle = 'Nueva Tienda';
$activePage = 'tiendas';
$basePath = '../..';

$errores = [];
$valores = [
    'id_tienda'     => '',
    'nombre_tienda' => '',
    'direcc_tienda' => '',
    'ciudad'        => '',
    'estado'        => '',
    'pais'          => '',
    'cod_postal'    => '',
    'terminos'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = (new Database())->getConnection();
        $tiendaModel = new Tienda($db);
        $validacion = $tiendaModel->validar($_POST, true);
        $valores = $validacion['datos'];
        $errores = $validacion['errores'];

        if (empty($errores)) {
            $tiendaModel->create($valores);
            header('Location: index.php?msg=creado');
            exit;
        }
    } catch (Throwable $e) {
        $errores[] = 'No se pudo guardar la tienda. Verifique los datos e intente nuevamente.';
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-2">Nueva Tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $basePath ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Nueva Tienda</li>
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
        <i class="fas fa-plus-circle me-1"></i> Registrar Tienda
    </div>
    <div class="card-body">
        <form method="post" action="crear.php" novalidate>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="id_tienda" class="form-label">ID Tienda *</label>
                    <input type="text" class="form-control" id="id_tienda" name="id_tienda" maxlength="4" required
                           value="<?= htmlspecialchars($valores['id_tienda'], ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Ej. 8001" />
                    <div class="form-text">Máximo 4 caracteres (clave única).</div>
                </div>
                <div class="col-md-9">
                    <label for="nombre_tienda" class="form-label">Nombre de la Tienda *</label>
                    <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="40" required
                           value="<?= htmlspecialchars($valores['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-6">
                    <label for="direcc_tienda" class="form-label">Dirección *</label>
                    <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="40" required
                           value="<?= htmlspecialchars($valores['direcc_tienda'], ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-6">
                    <label for="ciudad" class="form-label">Ciudad *</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="15" required
                           value="<?= htmlspecialchars($valores['ciudad'], ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado *</label>
                    <input type="text" class="form-control" id="estado" name="estado" maxlength="2" required
                           value="<?= htmlspecialchars($valores['estado'], ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Ej. CA" />
                </div>
                <div class="col-md-3">
                    <label for="pais" class="form-label">País *</label>
                    <input type="text" class="form-control" id="pais" name="pais" maxlength="3" required
                           value="<?= htmlspecialchars($valores['pais'], ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Ej. USA" />
                </div>
                <div class="col-md-3">
                    <label for="cod_postal" class="form-label">Código Postal *</label>
                    <input type="text" class="form-control" id="cod_postal" name="cod_postal" maxlength="5" required
                           value="<?= htmlspecialchars($valores['cod_postal'], ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-3">
                    <label for="terminos" class="form-label">Términos *</label>
                    <input type="text" class="form-control" id="terminos" name="terminos" maxlength="6" required
                           value="<?= htmlspecialchars($valores['terminos'], ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Ej. Net 30" />
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Guardar Tienda
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
