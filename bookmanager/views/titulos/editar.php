<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle = 'Editar Título';
$activePage = 'titulos';
$basePath = '../..';

$id = trim((string) ($_GET['id'] ?? $_POST['id_titulo'] ?? ''));
if ($id === '') {
    header('Location: index.php?msg=no_existe');
    exit;
}

$errores = [];
$publicadores = [];
$valores = [];

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $tituloActual = $tituloModel->getById($id);

    if ($tituloActual === null) {
        header('Location: index.php?msg=no_existe');
        exit;
    }

    $publicadores = $tituloModel->getPublicadores();
    $valores = $tituloActual;

    $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', (string) $tituloActual['fecha_pub']);
    $valores['fecha_pub_input'] = $dt instanceof DateTimeImmutable
        ? $dt->format('Y-m-d\TH:i:s')
        : (string) $tituloActual['fecha_pub'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $validacion = $tituloModel->validar($_POST, false);
        $valores = array_merge($valores, $validacion['datos']);
        $valores['id_titulo'] = $id;
        $errores = $validacion['errores'];

        if (empty($errores)) {
            $tituloModel->update($id, $validacion['datos']);
            header('Location: index.php?msg=editado');
            exit;
        }
    }
} catch (Throwable $e) {
    $errores[] = 'No se pudo actualizar el título. Verifique la conexión y los datos.';
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-2">Editar Título</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $basePath ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Editar Título</li>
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
        <i class="fas fa-edit me-1"></i> Modificar Título (<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>)
    </div>
    <div class="card-body">
        <form method="post" action="editar.php?id=<?= urlencode($id) ?>" novalidate>
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" />
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="id_titulo_display" class="form-label">ID Título</label>
                    <input type="text" class="form-control" id="id_titulo_display"
                           value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" disabled />
                </div>
                <div class="col-md-6">
                    <label for="titulo" class="form-label">Título *</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" maxlength="60" required
                           value="<?= htmlspecialchars((string) ($valores['titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-3">
                    <label for="tipo" class="form-label">Tipo *</label>
                    <input type="text" class="form-control" id="tipo" name="tipo" maxlength="15" required
                           value="<?= htmlspecialchars((string) ($valores['tipo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-4">
                    <label for="id_pub" class="form-label">Editorial *</label>
                    <select class="form-select" id="id_pub" name="id_pub" required>
                        <option value="">-- Seleccione una editorial --</option>
                        <?php foreach ($publicadores as $pub): ?>
                            <option value="<?= htmlspecialchars((string) $pub['id_pub'], ENT_QUOTES, 'UTF-8') ?>"
                                <?= (string) ($valores['id_pub'] ?? '') === (string) $pub['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars((string) $pub['nombre_pub'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio"
                           value="<?= htmlspecialchars((string) ($valores['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-2">
                    <label for="avance" class="form-label">Avance</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="avance" name="avance"
                           value="<?= htmlspecialchars((string) ($valores['avance'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-2">
                    <label for="total_ventas" class="form-label">Total Ventas</label>
                    <input type="number" step="1" min="0" class="form-control" id="total_ventas" name="total_ventas"
                           value="<?= htmlspecialchars((string) ($valores['total_ventas'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-2">
                    <label for="contrato" class="form-label">Contrato *</label>
                    <select class="form-select" id="contrato" name="contrato" required>
                        <option value="1" <?= (string) ($valores['contrato'] ?? '') === '1' ? 'selected' : '' ?>>1 (Sí)</option>
                        <option value="0" <?= (string) ($valores['contrato'] ?? '') === '0' ? 'selected' : '' ?>>0 (No)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="fecha_pub" class="form-label">Fecha de Publicación *</label>
                    <input type="datetime-local" step="1" class="form-control" id="fecha_pub" name="fecha_pub" required
                           value="<?= htmlspecialchars((string) ($valores['fecha_pub_input'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                </div>
                <div class="col-md-8">
                    <label for="notas" class="form-label">Notas</label>
                    <textarea class="form-control" id="notas" name="notas" rows="2" maxlength="255"><?= htmlspecialchars((string) ($valores['notas'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i> Actualizar Título
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
