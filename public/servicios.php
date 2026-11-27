<?php
require_once dirname(__DIR__) . '/src/Core/bootstrap.php';

$servicioModel = new ServicioModel();
$equipoModel = new EquipoModel();

$equipoIdFilter = isset($_GET['equipo_id']) ? filter_var($_GET['equipo_id'], FILTER_VALIDATE_INT) : null;
$equipoFiltrado = ($equipoIdFilter && $equipoIdFilter > 0) ? $equipoModel->find($equipoIdFilter) : null;

$filters = [
    'q'                => trim((string) ($_GET['q'] ?? '')),
    'tipo_servicio'    => trim((string) ($_GET['tipo_servicio'] ?? '')),
    'tecnico_asignado' => trim((string) ($_GET['tecnico_asignado'] ?? '')),
    'equipo_id'        => $equipoFiltrado ? (int) $equipoFiltrado['equipo_id'] : null,
];

$page = max(1, (int) ($_GET['page'] ?? 1));
$pagination = $servicioModel->paginateWithEquipos($filters, $page, 10);
$technicians = $servicioModel->getDistinctTechnicians();
$stats = $servicioModel->getStats();

$pageTitle = t('servicios_title');
require dirname(__DIR__) . '/templates/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold mb-0"><?= e(t('servicios_title')) ?></h1>
        </div>
        <p class="text-body-secondary mb-2"><?= e(t('servicios_subtitle')) ?></p>
        <span class="badge sql-badge px-2 py-1">
            <i class="bi bi-database-check me-1"></i><?= e(t('sql_join_badge')) ?>
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-pc-display-horizontal me-1"></i><?= e(t('nav_equipos')) ?>
        </a>
        <a href="servicio_form.php<?= $equipoFiltrado ? '?equipo_id=' . e($equipoFiltrado['equipo_id']) : '' ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-1"></i><?= e(t('nav_nuevo_servicio')) ?>
        </a>
    </div>
</div>

<?php if ($equipoFiltrado): ?>
    <div class="alert alert-info d-flex flex-wrap justify-content-between align-items-center gap-2 shadow-sm">
        <div>
            <i class="bi bi-funnel-fill me-1"></i>
            <strong><?= e($equipoFiltrado['numero_serie']) ?></strong> —
            <?= e($equipoFiltrado['marca']) ?> <?= e($equipoFiltrado['modelo']) ?>
            (<?= e($equipoFiltrado['cliente_nombre']) ?>)
        </div>
        <a href="servicios.php" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-x-lg me-1"></i><?= e(t('btn_clear')) ?>
        </a>
    </div>
<?php endif; ?>

<!-- Tarjetas de resumen (KPIs de Servicios) -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card tf-card kpi-card h-100 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-body-secondary"><?= e(t('kpi_total_servicios')) ?></div>
                    <div class="h3 fw-bold mb-0"><?= e($stats['total']) ?></div>
                </div>
                <div class="kpi-icon"><i class="bi bi-tools"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card tf-card kpi-card h-100 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-body-secondary"><?= e(t('kpi_ingresos_totales')) ?></div>
                    <div class="h3 fw-bold mb-0">$<?= e(number_format((float) $stats['ingresos'], 2)) ?></div>
                </div>
                <div class="kpi-icon"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card tf-card kpi-card h-100 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-body-secondary"><?= e(t('kpi_costo_promedio')) ?></div>
                    <div class="h3 fw-bold mb-0">$<?= e(number_format((float) $stats['promedio'], 2)) ?></div>
                </div>
                <div class="kpi-icon"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Buscador y filtros sobre el INNER JOIN -->
<div class="card tf-card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="servicios.php" class="row g-3 align-items-end">
            <?php if ($equipoFiltrado): ?>
                <input type="hidden" name="equipo_id" value="<?= e($equipoFiltrado['equipo_id']) ?>">
            <?php endif; ?>

            <div class="col-12 col-lg-4">
                <label for="q" class="form-label small fw-semibold"><?= e(t('search_label')) ?></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        class="form-control"
                        id="q"
                        name="q"
                        value="<?= e($filters['q']) ?>"
                        placeholder="<?= e(t('search_servicios_ph')) ?>"
                    >
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="tipo_servicio" class="form-label small fw-semibold"><?= e(t('filter_tipo_servicio')) ?></label>
                <select class="form-select" id="tipo_servicio" name="tipo_servicio">
                    <option value=""><?= e(t('filter_all')) ?></option>
                    <?php foreach (Validator::TIPOS_SERVICIO as $tipo): ?>
                        <option value="<?= e($tipo) ?>" <?= $filters['tipo_servicio'] === $tipo ? 'selected' : '' ?>>
                            <?= e(tEnum('servicio', $tipo)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="tecnico_asignado" class="form-label small fw-semibold"><?= e(t('filter_tecnico')) ?></label>
                <select class="form-select" id="tecnico_asignado" name="tecnico_asignado">
                    <option value=""><?= e(t('filter_all')) ?></option>
                    <?php foreach ($technicians as $tech): ?>
                        <option value="<?= e($tech) ?>" <?= $filters['tecnico_asignado'] === $tech ? 'selected' : '' ?>>
                            <?= e($tech) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel-fill me-1"></i><?= e(t('btn_filter')) ?>
                </button>
                <a href="servicios.php" class="btn btn-outline-secondary" title="<?= e(t('btn_clear')) ?>">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla responsiva de resultados INNER JOIN -->
<div class="card tf-card shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($pagination['rows'])): ?>
            <div class="text-center py-5 px-3">
                <i class="bi bi-wrench-adjustable fs-1 text-body-secondary"></i>
                <h2 class="h5 mt-3"><?= e(t('no_results_title')) ?></h2>
                <p class="text-body-secondary mb-3"><?= e(t('no_results_body')) ?></p>
                <a href="servicios.php" class="btn btn-sm btn-outline-primary"><?= e(t('btn_clear')) ?></a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><?= e(t('col_folio')) ?></th>
                            <th><?= e(t('col_equipo')) ?> / <?= e(t('col_cliente')) ?></th>
                            <th><?= e(t('col_fecha_servicio')) ?></th>
                            <th><?= e(t('col_tipo_servicio')) ?></th>
                            <th><?= e(t('col_tecnico')) ?></th>
                            <th><?= e(t('col_insumos')) ?></th>
                            <th class="text-end"><?= e(t('col_costo')) ?></th>
                            <th class="text-end"><?= e(t('col_acciones')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagination['rows'] as $row): ?>
                            <?php
                            $deleteMsg = t('modal_delete_servicio', ['item' => $row['folio_servicio']]);
                            ?>
                            <tr>
                                <td class="text-nowrap">
                                    <span class="code-pill"><?= e($row['folio_servicio']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        <?= e($row['marca']) ?> <?= e($row['modelo']) ?>
                                        <span class="badge <?= e(statusBadgeClass($row['estado_actual'])) ?> ms-1">
                                            <?= e(tEnum('estado', $row['estado_actual'])) ?>
                                        </span>
                                    </div>
                                    <div class="small text-body-secondary">
                                        <strong><?= e($row['numero_serie']) ?></strong> · <?= e($row['cliente_nombre']) ?>
                                    </div>
                                </td>
                                <td class="small text-nowrap"><?= e($row['fecha_servicio']) ?></td>
                                <td>
                                    <span class="badge text-bg-light border text-body">
                                        <?= e(tEnum('servicio', $row['tipo_servicio'])) ?>
                                    </span>
                                </td>
                                <td class="small"><?= e($row['tecnico_asignado']) ?></td>
                                <td style="max-width: 260px;">
                                    <div class="small"><?= e($row['insumos_utilizados']) ?></div>
                                    <?php if (!empty($row['observaciones'])): ?>
                                        <div class="small text-body-secondary fst-italic">
                                            <?= e($row['observaciones']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end fw-semibold text-nowrap">
                                    $<?= e(number_format((float) $row['costo'], 2)) ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a
                                        href="servicio_form.php?equipo_id=<?= e($row['equipo_id']) ?>&num_servicio=<?= e($row['num_servicio']) ?>"
                                        class="btn btn-sm btn-outline-primary"
                                        title="<?= e(t('btn_edit')) ?>"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        title="<?= e(t('btn_delete')) ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-action="actions/servicio_delete.php"
                                        data-equipo-id="<?= e($row['equipo_id']) ?>"
                                        data-num-servicio="<?= e($row['num_servicio']) ?>"
                                        data-message="<?= e($deleteMsg) ?>"
                                    >
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php if (!empty($pagination['rows'])): ?>
        <div class="card-footer bg-transparent border-top">
            <?php require dirname(__DIR__) . '/templates/pagination.php'; ?>
        </div>
    <?php endif; ?>
</div>

<?php require dirname(__DIR__) . '/templates/footer.php'; ?>