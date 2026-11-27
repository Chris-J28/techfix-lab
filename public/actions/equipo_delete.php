<?php
require_once dirname(__DIR__, 2) . '/src/Core/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!Csrf::verify($_POST['_csrf'] ?? null)) {
    Flash::add('danger', t('flash_csrf_error'));
    header('Location: ../index.php');
    exit;
}

$equipoId = filter_var($_POST['equipo_id'] ?? null, FILTER_VALIDATE_INT);
if ($equipoId === false || $equipoId < 1) {
    Flash::add('warning', t('flash_not_found'));
    header('Location: ../index.php');
    exit;
}

try {
    $equipoModel = new EquipoModel();
    if ($equipoModel->delete($equipoId)) {
        Flash::add('success', t('flash_equipo_deleted'));
    } else {
        Flash::add('warning', t('flash_not_found'));
    }
} catch (Throwable $ex) {
    Flash::add('danger', t('flash_db_error'));
}

header('Location: ../index.php');
exit;