<?php
require_once dirname(__DIR__) . '/src/Core/bootstrap.php';

$equipoModel = new EquipoModel();
$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;
$isEdit = ($id !== null && $id !== false && $id > 0);

$values = [
    'numero_serie'     => '',
    'cliente_nombre'   => '',
    'cliente_telefono' => '',
    'tipo_equipo'      => 'Laptop',
    'marca'            => '',
    'modelo'           => '',
    'procesador'       => '',
    'ram_gb'           => '16',
    'almacenamiento'   => '',
    'estado_actual'    => 'Recibido',
    'fecha_ingreso'    => date('Y-m-d'),
];
$errors = [];

if ($isEdit) {
    $existing = $equipoModel->find($id);
    if (!$existing) {
        Flash::add('warning', t('flash_not_found'));
        header('Location: index.php');
        exit;
    }
    $values = array_merge($values, $existing);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['_csrf'] ?? null)) {
        Flash::add('danger', t('flash_csrf_error'));
        header('Location: index.php');
        exit;
    }

    $result = Validator::validateEquipo($_POST);
    $values = $result['data'];
    $errors = $result['errors'];

    if (empty($errors) && $equipoModel->existsSerial($values['numero_serie'], $isEdit ? $id : null)) {
        $errors['numero_serie'] = t('flash_duplicate_serial');
        Flash::add('danger', t('flash_duplicate_serial'));
    } elseif (!empty($errors)) {
        Flash::add('warning', t('flash_validation_warn'));
    } else {
        try {
            if ($isEdit) {
                $affected = $equipoModel->update($id, $values);
                if ($affected > 0) {
                    Flash::add('success', t('flash_equipo_updated'));
                } else {
                    Flash::add('warning', t('flash_no_changes'));
                }
            } else {
                $equipoModel->create($values);
                Flash::add('success', t('flash_equipo_created'));
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $errors['numero_serie'] = t('flash_duplicate_serial');
                Flash::add('danger', t('flash_duplicate_serial'));
            } else {
                Flash::add('danger', t('flash_db_error'));
            }
        }
    }
}

$suggestedBrands = array_unique(array_merge(
    ['ASUS', 'Lenovo', 'Dell', 'HP', 'Acer', 'MSI', 'Apple', 'Armada'],
    $equipoModel->getDistinctBrands()
));
sort($suggestedBrands);

$pageTitle = $isEdit ? t('form_equipo_edit', ['id' => $id]) : t('form_equipo_create');
require dirname(__DIR__) . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1"><?= e($pageTitle) ?></h1>
        <p class="text-body-secondary mb-0"><?= e(t('form_equipo_help')) ?></p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i><?= e(t('btn_back')) ?>
    </a>
</div>

<div class="card tf-card shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="equipo_form.php<?= $isEdit ? '?id=' . e($id) : '' ?>" class="needs-validation" novalidate>
            <?= Csrf::field() ?>

            <div class="row g-3">
                <!-- Campo 1: Numero de serie -->
                <div class="col-12 col-md-4">
                    <label for="numero_serie" class="form-label fw-semibold"><?= e(t('col_serie')) ?> *</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['numero_serie']) ? 'is-invalid' : '' ?>"
                        id="numero_serie"
                        name="numero_serie"
                        value="<?= e($values['numero_serie']) ?>"
                        required
                        minlength="4"
                        maxlength="60"
                        pattern="[A-Za-z0-9_-]{4,60}"
                        placeholder="TF-ASU-26-101"
                    >
                    <div class="invalid-feedback"><?= e($errors['numero_serie'] ?? t('val_serial')) ?></div>
                </div>

                <!-- Campo 2: Nombre del cliente -->
                <div class="col-12 col-md-5">
                    <label for="cliente_nombre" class="form-label fw-semibold"><?= e(t('col_cliente')) ?> *</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['cliente_nombre']) ? 'is-invalid' : '' ?>"
                        id="cliente_nombre"
                        name="cliente_nombre"
                        value="<?= e($values['cliente_nombre']) ?>"
                        required
                        minlength="3"
                        maxlength="100"
                    >
                    <div class="invalid-feedback"><?= e($errors['cliente_nombre'] ?? t('val_client_name')) ?></div>
                </div>

                <!-- Campo 3: Telefono del cliente -->
                <div class="col-12 col-md-3">
                    <label for="cliente_telefono" class="form-label fw-semibold"><?= e(t('col_telefono')) ?> *</label>
                    <input
                        type="tel"
                        class="form-control <?= isset($errors['cliente_telefono']) ? 'is-invalid' : '' ?>"
                        id="cliente_telefono"
                        name="cliente_telefono"
                        value="<?= e($values['cliente_telefono']) ?>"
                        required
                        minlength="7"
                        maxlength="20"
                        pattern="[0-9+\s()-]{7,20}"
                        placeholder="33-1234-5678"
                    >
                    <div class="invalid-feedback"><?= e($errors['cliente_telefono'] ?? t('val_phone')) ?></div>
                </div>

                <!-- Campo 4: Tipo de equipo -->
                <div class="col-12 col-md-4">
                    <label for="tipo_equipo" class="form-label fw-semibold"><?= e(t('col_tipo_equipo')) ?> *</label>
                    <select class="form-select <?= isset($errors['tipo_equipo']) ? 'is-invalid' : '' ?>" id="tipo_equipo" name="tipo_equipo" required>
                        <option value=""><?= e(t('form_select_option')) ?></option>
                        <?php foreach (Validator::TIPOS_EQUIPO as $tipo): ?>
                            <option value="<?= e($tipo) ?>" <?= $values['tipo_equipo'] === $tipo ? 'selected' : '' ?>>
                                <?= e(tEnum('tipo', $tipo)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e($errors['tipo_equipo'] ?? t('val_device_type')) ?></div>
                </div>

                <!-- Campo 5: Marca -->
                <div class="col-12 col-md-4">
                    <label for="marca" class="form-label fw-semibold"><?= e(t('col_marca')) ?> *</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['marca']) ? 'is-invalid' : '' ?>"
                        id="marca"
                        name="marca"
                        list="brandSuggestions"
                        value="<?= e($values['marca']) ?>"
                        required
                        minlength="2"
                        maxlength="50"
                    >
                    <datalist id="brandSuggestions">
                        <?php foreach ($suggestedBrands as $brand): ?>
                            <option value="<?= e($brand) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                    <div class="invalid-feedback"><?= e($errors['marca'] ?? t('val_brand')) ?></div>
                </div>

                <!-- Campo 6: Modelo -->
                <div class="col-12 col-md-4">
                    <label for="modelo" class="form-label fw-semibold"><?= e(t('col_modelo')) ?> *</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['modelo']) ? 'is-invalid' : '' ?>"
                        id="modelo"
                        name="modelo"
                        value="<?= e($values['modelo']) ?>"
                        required
                        minlength="2"
                        maxlength="80"
                    >
                    <div class="invalid-feedback"><?= e($errors['modelo'] ?? t('val_model')) ?></div>
                </div>

                <!-- Campo 7: Procesador -->
                <div class="col-12 col-md-5">
                    <label for="procesador" class="form-label fw-semibold"><?= e(t('col_procesador')) ?> *</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['procesador']) ? 'is-invalid' : '' ?>"
                        id="procesador"
                        name="procesador"
                        value="<?= e($values['procesador']) ?>"
                        required
                        minlength="3"
                        maxlength="80"
                        placeholder="Intel Core i7-12700H"
                    >
                    <div class="invalid-feedback"><?= e($errors['procesador'] ?? t('val_cpu')) ?></div>
                </div>

                <!-- Campo 8: RAM (GB) -->
                <div class="col-12 col-md-2">
                    <label for="ram_gb" class="form-label fw-semibold"><?= e(t('col_ram')) ?> *</label>
                    <input
                        type="number"
                        class="form-control <?= isset($errors['ram_gb']) ? 'is-invalid' : '' ?>"
                        id="ram_gb"
                        name="ram_gb"
                        value="<?= e($values['ram_gb']) ?>"
                        required
                        min="1"
                        max="1024"
                        step="1"
                    >
                    <div class="invalid-feedback"><?= e($errors['ram_gb'] ?? t('val_ram')) ?></div>
                </div>

                <!-- Campo 9: Almacenamiento -->
                <div class="col-12 col-md-5">
                    <label for="almacenamiento" class="form-label fw-semibold"><?= e(t('col_almacenamiento')) ?> *</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['almacenamiento']) ? 'is-invalid' : '' ?>"
                        id="almacenamiento"
                        name="almacenamiento"
                        value="<?= e($values['almacenamiento']) ?>"
                        required
                        minlength="3"
                        maxlength="80"
                        placeholder="1 TB NVMe SSD"
                    >
                    <div class="invalid-feedback"><?= e($errors['almacenamiento'] ?? t('val_storage')) ?></div>
                </div>

                <!-- Campo 10: Estado actual -->
                <div class="col-12 col-md-6">
                    <label for="estado_actual" class="form-label fw-semibold"><?= e(t('col_estado')) ?> *</label>
                    <select class="form-select <?= isset($errors['estado_actual']) ? 'is-invalid' : '' ?>" id="estado_actual" name="estado_actual" required>
                        <?php foreach (Validator::ESTADOS_EQUIPO as $estado): ?>
                            <option value="<?= e($estado) ?>" <?= $values['estado_actual'] === $estado ? 'selected' : '' ?>>
                                <?= e(tEnum('estado', $estado)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e($errors['estado_actual'] ?? t('val_status')) ?></div>
                </div>

                <!-- Campo 11: Fecha de ingreso -->
                <div class="col-12 col-md-6">
                    <label for="fecha_ingreso" class="form-label fw-semibold"><?= e(t('col_fecha_ingreso')) ?> *</label>
                    <input
                        type="date"
                        class="form-control <?= isset($errors['fecha_ingreso']) ? 'is-invalid' : '' ?>"
                        id="fecha_ingreso"
                        name="fecha_ingreso"
                        value="<?= e($values['fecha_ingreso']) ?>"
                        required
                    >
                    <div class="invalid-feedback"><?= e($errors['fecha_ingreso'] ?? t('val_date')) ?></div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg me-1"></i><?= e(t('btn_cancel')) ?>
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i><?= e($isEdit ? t('btn_update') : t('btn_save')) ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php require dirname(__DIR__) . '/templates/footer.php'; ?>