<?php
require_once dirname(__DIR__) . '/src/Core/bootstrap.php';

$equipoModel = new EquipoModel();

$filters = [
    'q'             => trim((string) ($_GET['q'] ?? '')),
    'tipo_equipo'   => trim((string) ($_GET['tipo_equipo'] ?? '')),
    'marca'         => trim((string) ($_GET['marca'] ?? '')),
    'estado_actual' => trim((string) ($_GET['estado_actual'] ?? '')),
];

$page = max(1, (int) ($_GET['page'] ?? 1));
$pagination = $equipoModel->paginate($filters, $page, 10);
$brands = $equipoModel->getDistinctBrands();
$stats = $equipoModel->getStats();

$pageTitle = t('equipos_title');
require dirname(__DIR__) . '/templates/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1"><?= e(t('equipos_title')) ?></h1>
        <p class="text-body-secondary mb-0"><?= e(t('equipos_subtitle')) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="servicios.php" class="btn btn-outline-primary">
            <i class="bi bi-tools me-1"></i><?= e(t('nav_servicios')) ?>
        </a>
        <a href="equipo_form.php" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-1"></i><?= e(t('nav_nuevo_equipo')) ?>
        </a>
    </div>
</div>

<!-- Tarjetas de resumen (KPIs) -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card tf-card kpi-card h-100 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-body-secondary"><?= e(t('kpi_total_equipos')) ?></div>
                    <div class="h3 fw-bold mb-0"><?= e($stats['total']) ?></div>
                </div>
                <div class="kpi-icon"><i class="bi bi-laptop"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card tf-card kpi-card h-100 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-body-secondary"><?= e(t('kpi_en_proceso')) ?></div>
                    <div class="h3 fw-bold mb-0"><?= e($stats['activos']) ?></div>
                </div>
                <div class="kpi-icon"><i class="bi bi-wrench-adjustable"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card tf-card kpi-card h-100 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-body-secondary"><?= e(t('kpi_listos_entregados')) ?></div>
                    <div class="h3 fw-bold mb-0"><?= e($stats['completados']) ?></div>
                </div>
                <div class="kpi-icon"><i class="bi bi-check2-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Buscador y filtros combinables -->
<div class="card tf-card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3 align-items-end">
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
                        placeholder="<?= e(t('search_equipos_ph')) ?>"
                    >
                </div>
            </div>

            <div class="col-12 col-sm-4 col-lg-2">
                <label for="tipo_equipo" class="form-label small fw-semibold"><?= e(t('filter_tipo')) ?></label>
                <select class="form-select" id="tipo_equipo" name="tipo_equipo">
                    <option value=""><?= e(t('filter_all')) ?></option>
                    <?php foreach (Validator::TIPOS_EQUIPO as $tipo): ?>
                        <option value="<?= e($tipo) ?>" <?= $filters['tipo_equipo'] === $tipo ? 'selected' : '' ?>>
                            <?= e(tEnum('tipo', $tipo)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-sm-4 col-lg-2">
                <label for="marca" class="form-label small fw-semibold"><?= e(t('filter_marca')) ?></label>
                <select class="form-select" id="marca" name="marca">
                    <option value=""><?= e(t('filter_all')) ?></option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= e($brand) ?>" <?= $filters['marca'] === $brand ? 'selected' : '' ?>>
                            <?= e($brand) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-sm-4 col-lg-2">
                <label for="estado_actual" class="form-label small fw-semibold"><?= e(t('filter_estado')) ?></label>
                <select class="form-select" id="estado_actual" name="estado_actual">
                    <option value=""><?= e(t('filter_all')) ?></option>
                    <?php foreach (Validator::ESTADOS_EQUIPO as $estado): ?>
                        <option value="<?= e($estado) ?>" <?= $filters['estado_actual'] === $estado ? 'selected' : '' ?>>
                            <?= e(tEnum('estado', $estado)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel-fill me-1"></i><?= e(t('btn_filter')) ?>
                </button>
                <a href="index.php" class="btn btn-outline-secondary" title="<?= e(t('btn_clear')) ?>">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla responsiva de Equipos -->
<div class="card tf-card shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($pagination['rows'])): ?>
            <div class="text-center py-5 px-3">
                <i class="bi bi-inbox fs-1 text-body-secondary"></i>
                <h2 class="h5 mt-3"><?= e(t('no_results_title')) ?></h2>
                <p class="text-body-secondary mb-3"><?= e(t('no_results_body')) ?></p>
                <a href="index.php" class="btn btn-sm btn-outline-primary"><?= e(t('btn_clear')) ?></a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><?= e(t('col_id')) ?></th>
                            <th><?= e(t('col_serie')) ?></th>
                            <th><?= e(t('col_cliente')) ?></th>
                            <th><?= e(t('col_equipo')) ?></th>
                            <th><?= e(t('col_procesador')) ?> / <?= e(t('col_ram')) ?></th>
                            <th><?= e(t('col_estado')) ?></th>
                            <th><?= e(t('col_fecha_ingreso')) ?></th>
                            <th class="text-center"><?= e(t('col_servicios_count')) ?></th>
                            <th class="text-end"><?= e(t('col_acciones')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagination['rows'] as $row): ?>
                            <?php
                            $itemLabel = $row['numero_serie'] . ' (' . $row['marca'] . ' ' . $row['modelo'] . ')';
                            $deleteMsg = t('modal_delete_equipo', ['item' => $itemLabel]);
                            ?>
                            <tr>
                                <td class="fw-semibold text-body-secondary">#<?= e($row['equipo_id']) ?></td>
                                <td><span class="code-pill"><?= e($row['numero_serie']) ?></span></td>
                                <td>
                                    <div class="fw-semibold"><?= e($row['cliente_nombre']) ?></div>
                                    <div class="small text-body-secondary">
                                        <i class="bi bi-telephone me-1"></i><?= e($row['cliente_telefono']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= e($row['marca']) ?> <?= e($row['modelo']) ?></div>
                                    <div class="small text-body-secondary"><?= e(tEnum('tipo', $row['tipo_equipo'])) ?></div>
                                </td>
                                <td>
                                    <div class="small"><?= e($row['procesador']) ?></div>
                                    <div class="small text-body-secondary">
                                        <?= e($row['ram_gb']) ?> GB RAM · <?= e($row['almacenamiento']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?= e(statusBadgeClass($row['estado_actual'])) ?>">
                                        <?= e(tEnum('estado', $row['estado_actual'])) ?>
                                    </span>
                                </td>
                                <td class="small text-nowrap"><?= e($row['fecha_ingreso']) ?></td>
                                <td class="text-center">
                                    <a href="servicios.php?equipo_id=<?= e($row['equipo_id']) ?>" class="badge rounded-pill text-bg-secondary text-decoration-none">
                                        <i class="bi bi-wrench me-1"></i><?= e($row['total_servicios']) ?>
                                    </a>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="servicio_form.php?equipo_id=<?= e($row['equipo_id']) ?>" class="btn btn-sm btn-outline-success" title="<?= e(t('btn_add_service')) ?>">
                                        <i class="bi bi-plus-lg"></i>
                                    </a>
                                    <a href="equipo_form.php?id=<?= e($row['equipo_id']) ?>" class="btn btn-sm btn-outline-primary" title="<?= e(t('btn_edit')) ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        title="<?= e(t('btn_delete')) ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-action="actions/equipo_delete.php"
                                        data-equipo-id="<?= e($row['equipo_id']) ?>"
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