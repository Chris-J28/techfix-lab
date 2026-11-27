<?php
require_once dirname(__DIR__) . '/src/Core/bootstrap.php';

$servicioModel = new ServicioModel();
$equipoModel = new EquipoModel();

$equipoIdParam = isset($_GET['equipo_id']) ? filter_var($_GET['equipo_id'], FILTER_VALIDATE_INT) : null;
$numServicioParam = isset($_GET['num_servicio']) ? filter_var($_GET['num_servicio'], FILTER_VALIDATE_INT) : null;
$isEdit = ($equipoIdParam && $equipoIdParam > 0 && $numServicioParam && $numServicioParam > 0);

$values = [
    'equipo_id'          => ($equipoIdParam && $equipoIdParam > 0) ? (int) $equipoIdParam : '',
    'fecha_servicio'     => date('Y-m-d'),
    'tipo_servicio'      => 'Mantenimiento Preventivo',
    'tecnico_asignado'   => '',
    'insumos_utilizados' => '',
    'costo'              => '500.00',
    'observaciones'      => '',
];
$errors = [];
$existingServicio = null;

if ($isEdit) {
    $existingServicio = $servicioModel->find((int) $equipoIdParam, (int) $numServicioParam);
    if (!$existingServicio) {
        Flash::add('warning', t('flash_not_found'));
        header('Location: servicios.php');
        exit;
    }
    $values = array_merge($values, $existingServicio);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify($_POST['_csrf'] ?? null)) {
        Flash::add('danger', t('flash_csrf_error'));
        header('Location: servicios.php');
        exit;
    }

    $postData = $_POST;
    if ($isEdit) {
        // En edicion de entidad debil, la llave primaria (equipo_id, num_servicio) es inmutable
        $postData['equipo_id'] = (int) $equipoIdParam;
    }

    $result = Validator::validateServicio($postData);
    $values = $result['data'];
    $errors = $result['errors'];

    $equipoAsociado = null;
    if (empty($errors['equipo_id'])) {
        $equipoAsociado = $equipoModel->find((int) $values['equipo_id']);
        if (!$equipoAsociado) {
            $errors['equipo_id'] = t('val_device_required');
        }
    }

    // Regla de negocio: la fecha del servicio no puede ser anterior al ingreso del equipo
    if (empty($errors['fecha_servicio']) && $equipoAsociado && $values['fecha_servicio'] < $equipoAsociado['fecha_ingreso']) {
        $errors['fecha_servicio'] = t('flash_date_before_in', ['date' => $equipoAsociado['fecha_ingreso']]);
        Flash::add('danger', $errors['fecha_servicio']);
    } elseif (!empty($errors)) {
        Flash::add('warning', t('flash_validation_warn'));
    } else {
        try {
            if ($isEdit) {
                $affected = $servicioModel->update((int) $equipoIdParam, (int) $numServicioParam, $values);
                if ($affected > 0) {
                    Flash::add('success', t('flash_servicio_updated'));
                } else {
                    Flash::add('warning', t('flash_no_changes'));
                }
            } else {
                $nextNum = $servicioModel->create($values);
                Flash::add('success', t('flash_servicio_created', ['num' => $nextNum]));
            }
            header('Location: servicios.php');
            exit;
        } catch (Throwable $ex) {
            Flash::add('danger', t('flash_db_error'));
        }
    }
}

$equiposSelect = $equipoModel->getAllForSelect();
$suggestedTechs = array_unique(array_merge(
    ['Ing. Carlos Mendez', 'Tec. Laura Paredes', 'Ing. Andres Lozano', 'Tec. Sofia Renteria'],
    $servicioModel->getDistinctTechnicians()
));
sort($suggestedTechs);

$pageTitle = $isEdit
    ? t('form_servicio_edit', ['eq' => $equipoIdParam, 'num' => $numServicioParam])
    : t('form_servicio_create');

require dirname(__DIR__) . '/templates/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1"><?= e($pageTitle) ?></h1>
        <p class="text-body-secondary mb-0"><?= e(t('servicios_subtitle')) ?></p>
    </div>
    <a href="servicios.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i><?= e(t('btn_back')) ?>
    </a>
</div>

<div class="card tf-card shadow-sm">
    <div class="card-body p-4">
        <form
            method="POST"
            action="servicio_form.php<?= $isEdit ? '?equipo_id=' . e($equipoIdParam) . '&num_servicio=' . e($numServicioParam) : '' ?>"
            class="needs-validation"
            novalidate
        >
            <?= Csrf::field() ?>

            <div class="row g-3">
                <!-- Equipo asociado (FK identificadora) -->
                <div class="col-12">
                    <label for="equipo_id" class="form-label fw-semibold"><?= e(t('col_equipo')) ?> *</label>
                    <?php if ($isEdit && $existingServicio): ?>
                        <input type="hidden" name="equipo_id" value="<?= e($equipoIdParam) ?>">
                        <input
                            type="text"
                            class="form-control"
                            value="#<?= e($existingServicio['equipo_id']) ?> | <?= e($existingServicio['numero_serie']) ?> — <?= e($existingServicio['marca']) ?> <?= e($existingServicio['modelo']) ?> (<?= e($existingServicio['cliente_nombre']) ?>)"
                            readonly
                            disabled
                        >
                    <?php else: ?>
                        <select
                            class="form-select <?= isset($errors['equipo_id']) ? 'is-invalid' : '' ?>"
                            id="equipo_id"
                            name="equipo_id"
                            required
                        >
                            <option value=""><?= e(t('form_servicio_select_eq')) ?></option>
                            <?php foreach ($equiposSelect as $eq): ?>
                                <option value="<?= e($eq['equipo_id']) ?>" <?= (string) $values['equipo_id'] === (string) $eq['equipo_id'] ? 'selected' : '' ?>>
                                    #<?= e($eq['equipo_id']) ?> | <?= e($eq['numero_serie']) ?> — <?= e($eq['marca']) ?> <?= e($eq['modelo']) ?> (<?= e($eq['cliente_nombre']) ?>) [<?= e($eq['fecha_ingreso']) ?>]
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= e($errors['equipo_id'] ?? t('val_device_required')) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Tipo de servicio -->
                <div class="col-12 col-md-5">
                    <label for="tipo_servicio" class="form-label fw-semibold"><?= e(t('col_tipo_servicio')) ?> *</label>
                    <select class="form-select <?= isset($errors['tipo_servicio']) ? 'is-invalid' : '' ?>" id="tipo_servicio" name="tipo_servicio" required>
                        <option value=""><?= e(t('form_select_option')) ?></option>
                        <?php foreach (Validator::TIPOS_SERVICIO as $tipo): ?>
                            <option value="<?= e($tipo) ?>" <?= $values['tipo_servicio'] === $tipo ? 'selected' : '' ?>>
                                <?= e(tEnum('servicio', $tipo)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e($errors['tipo_servicio'] ?? t('val_service_type')) ?></div>
                </div>

                <!-- Fecha de servicio -->
                <div class="col-12 col-md-4">
                    <label for="fecha_servicio" class="form-label fw-semibold"><?= e(t('col_fecha_servicio')) ?> *</label>
                    <input
                        type="date"
                        class="form-control <?= isset($errors['fecha_servicio']) ? 'is-invalid' : '' ?>"
                        id="fecha_servicio"
                        name="fecha_servicio"
                        value="<?= e($values['fecha_servicio']) ?>"
                        required
                    >
                    <div class="invalid-feedback"><?= e($errors['fecha_servicio'] ?? t('val_date')) ?></div>
                </div>

                <!-- Costo -->
                <div class="col-12 col-md-3">
                    <label for="costo" class="form-label fw-semibold"><?= e(t('col_costo')) ?> *</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text">$</span>
                        <input
                            type="number"
                            class="form-control <?= isset($errors['costo']) ? 'is-invalid' : '' ?>"
                            id="costo"
                            name="costo"
                            value="<?= e($values['costo']) ?>"
                            required
                            min="0"
                            max="999999.99"
                            step="0.01"
                        >
                        <div class="invalid-feedback"><?= e($errors['costo'] ?? t('val_cost')) ?></div>
                    </div>
                </div>

                <!-- Tecnico asignado -->
                <div class="col-12 col-md-5">
                    <label for="tecnico_asignado" class="form-label fw-semibold"><?= e(t('col_tecnico')) ?> *</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['tecnico_asignado']) ? 'is-invalid' : '' ?>"
                        id="tecnico_asignado"
                        name="tecnico_asignado"
                        list="techSuggestions"
                        value="<?= e($values['tecnico_asignado']) ?>"
                        required
                        minlength="3"
                        maxlength="80"
                    >
                    <datalist id="techSuggestions">
                        <?php foreach ($suggestedTechs as $tech): ?>
                            <option value="<?= e($tech) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                    <div class="invalid-feedback"><?= e($errors['tecnico_asignado'] ?? t('val_tech')) ?></div>
                </div>

                <!-- Insumos utilizados -->
                <div class="col-12 col-md-7">
                    <label for="insumos_utilizados" class="form-label fw-semibold"><?= e(t('col_insumos')) ?> *</label>
                    <input
                        type="text"
                        class="form-control <?= isset($errors['insumos_utilizados']) ? 'is-invalid' : '' ?>"
                        id="insumos_utilizados"
                        name="insumos_utilizados"
                        value="<?= e($values['insumos_utilizados']) ?>"
                        required
                        minlength="3"
                        maxlength="150"
                        placeholder="Pasta termica, alcohol isopropilico, pads termicos"
                    >
                    <div class="invalid-feedback"><?= e($errors['insumos_utilizados'] ?? t('val_supplies')) ?></div>
                </div>

                <!-- Observaciones tecnicas -->
                <div class="col-12">
                    <label for="observaciones" class="form-label fw-semibold"><?= e(t('col_observaciones')) ?></label>
                    <textarea
                        class="form-control <?= isset($errors['observaciones']) ? 'is-invalid' : '' ?>"
                        id="observaciones"
                        name="observaciones"
                        rows="3"
                        maxlength="1000"
                        placeholder="<?= e(t('form_obs_placeholder')) ?>"
                    ><?= e($values['observaciones']) ?></textarea>
                    <div class="invalid-feedback"><?= e($errors['observaciones'] ?? t('val_notes')) ?></div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="servicios.php" class="btn btn-outline-secondary">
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