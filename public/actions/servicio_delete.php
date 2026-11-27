<?php
require_once dirname(__DIR__, 2) . '/src/Core/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../servicios.php');
    exit;
}

if (!Csrf::verify($_POST['_csrf'] ?? null)) {
    Flash::add('danger', t('flash_csrf_error'));
    header('Location: ../servicios.php');
    exit;
}

$equipoId = filter_var($_POST['equipo_id'] ?? null, FILTER_VALIDATE_INT);
$numServicio = filter_var($_POST['num_servicio'] ?? null, FILTER_VALIDATE_INT);

if ($equipoId === false || $equipoId < 1 || $numServicio === false || $numServicio < 1) {
    Flash::add('warning', t('flash_not_found'));
    header('Location: ../servicios.php');
    exit;
}

try {
    $servicioModel = new ServicioModel();
    if ($servicioModel->delete($equipoId, $numServicio)) {
        Flash::add('success', t('flash_servicio_deleted'));
    } else {
        Flash::add('warning', t('flash_not_found'));
    }
} catch (Throwable $ex) {
    Flash::add('danger', t('flash_db_error'));
}

header('Location: ../servicios.php');
exit;