<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$locale = I18n::getLocale();
$flashes = Flash::consumeAll();

if (!function_exists('statusBadgeClass')) {
    function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'Recibido'       => 'text-bg-secondary',
            'En Diagnostico' => 'text-bg-info',
            'En Reparacion'  => 'text-bg-warning',
            'Listo'          => 'text-bg-primary',
            'Entregado'      => 'text-bg-success',
            default          => 'text-bg-secondary',
        };
    }
}
?>
<!DOCTYPE html>
<html lang="<?= e($locale) ?>" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? t('app_name')) ?> | <?= e(t('app_name')) ?></title>

    <!-- Aplica el tema guardado antes del renderizado para evitar parpadeo -->
    <script>
        (function () {
            var savedTheme = localStorage.getItem('techfix_theme');
            if (savedTheme === 'dark' || savedTheme === 'light') {
                document.documentElement.setAttribute('data-bs-theme', savedTheme);
            }
        })();
    </script>

    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg sticky-top techfix-navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
            <span class="brand-badge"><i class="bi bi-cpu-fill"></i></span>
            <span><?= e(t('app_name')) ?></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= in_array($currentPage, ['index.php', 'equipo_form.php'], true) ? 'active fw-semibold' : '' ?>" href="index.php">
                        <i class="bi bi-pc-display-horizontal me-1"></i><?= e(t('nav_equipos')) ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= in_array($currentPage, ['servicios.php', 'servicio_form.php'], true) ? 'active fw-semibold' : '' ?>" href="servicios.php">
                        <i class="bi bi-tools me-1"></i><?= e(t('nav_servicios')) ?>
                    </a>
                </li>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Selector de idioma ES / EN conservando filtros y vista actual -->
                <div class="btn-group btn-group-sm" role="group" aria-label="<?= e(t('lang_switch')) ?>">
                    <a href="<?= e(queryUrl(['lang' => 'es'])) ?>" class="btn <?= $locale === 'es' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                        <i class="bi bi-translate me-1"></i>ES
                    </a>
                    <a href="<?= e(queryUrl(['lang' => 'en'])) ?>" class="btn <?= $locale === 'en' ? 'btn-primary' : 'btn-outline-secondary' ?>">
                        EN
                    </a>
                </div>

                <!-- Selector de tema Claro / Oscuro persistente -->
                <button
                    type="button"
                    id="themeToggleBtn"
                    class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1"
                    title="<?= e(t('theme_toggle')) ?>"
                    data-label-light="<?= e(t('theme_light')) ?>"
                    data-label-dark="<?= e(t('theme_dark')) ?>"
                >
                    <i class="bi bi-moon-stars-fill" id="themeToggleIcon"></i>
                    <span id="themeToggleText"><?= e(t('theme_dark')) ?></span>
                </button>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    <?php foreach ($flashes as $flash): ?>
        <?php
        $icon = match ($flash['type']) {
            'success' => 'bi-check-circle-fill',
            'danger'  => 'bi-x-octagon-fill',
            'warning' => 'bi-exclamation-triangle-fill',
            default   => 'bi-info-circle-fill',
        };
        ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
            <i class="bi <?= e($icon) ?> fs-5"></i>
            <div><?= e($flash['message']) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endforeach; ?>