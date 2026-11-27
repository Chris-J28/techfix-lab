<?php

class Validator
{
    public const TIPOS_EQUIPO = [
        'Laptop',
        'Escritorio',
        'Workstation',
        'All-in-One',
        'Mini PC',
    ];

    public const ESTADOS_EQUIPO = [
        'Recibido',
        'En Diagnostico',
        'En Reparacion',
        'Listo',
        'Entregado',
    ];

    public const TIPOS_SERVICIO = [
        'Mantenimiento Preventivo',
        'Cambio de Pasta Termica',
        'Limpieza Interna',
        'Actualizacion Hardware',
        'Reparacion de Bisagras',
        'Diagnostico',
    ];

    public static function validateEquipo(array $input): array
    {
        $data = [
            'numero_serie'     => trim((string) ($input['numero_serie'] ?? '')),
            'cliente_nombre'   => trim((string) ($input['cliente_nombre'] ?? '')),
            'cliente_telefono' => trim((string) ($input['cliente_telefono'] ?? '')),
            'tipo_equipo'      => trim((string) ($input['tipo_equipo'] ?? '')),
            'marca'            => trim((string) ($input['marca'] ?? '')),
            'modelo'           => trim((string) ($input['modelo'] ?? '')),
            'procesador'       => trim((string) ($input['procesador'] ?? '')),
            'ram_gb'           => trim((string) ($input['ram_gb'] ?? '')),
            'almacenamiento'   => trim((string) ($input['almacenamiento'] ?? '')),
            'estado_actual'    => trim((string) ($input['estado_actual'] ?? '')),
            'fecha_ingreso'    => trim((string) ($input['fecha_ingreso'] ?? '')),
        ];

        $errors = [];

        if ($data['numero_serie'] === '' || !preg_match('/^[A-Za-z0-9\-_]{4,60}$/', $data['numero_serie'])) {
            $errors['numero_serie'] = I18n::t('val_serial');
        }
        if (mb_strlen($data['cliente_nombre']) < 3 || mb_strlen($data['cliente_nombre']) > 100) {
            $errors['cliente_nombre'] = I18n::t('val_client_name');
        }
        if (!preg_match('/^[0-9\-\+\s\(\)]{7,20}$/', $data['cliente_telefono'])) {
            $errors['cliente_telefono'] = I18n::t('val_phone');
        }
        if (!in_array($data['tipo_equipo'], self::TIPOS_EQUIPO, true)) {
            $errors['tipo_equipo'] = I18n::t('val_device_type');
        }
        if (mb_strlen($data['marca']) < 2 || mb_strlen($data['marca']) > 50) {
            $errors['marca'] = I18n::t('val_brand');
        }
        if (mb_strlen($data['modelo']) < 2 || mb_strlen($data['modelo']) > 80) {
            $errors['modelo'] = I18n::t('val_model');
        }
        if (mb_strlen($data['procesador']) < 3 || mb_strlen($data['procesador']) > 80) {
            $errors['procesador'] = I18n::t('val_cpu');
        }

        $ram = filter_var($data['ram_gb'], FILTER_VALIDATE_INT);
        if ($ram === false || $ram < 1 || $ram > 1024) {
            $errors['ram_gb'] = I18n::t('val_ram');
        } else {
            $data['ram_gb'] = $ram;
        }

        if (mb_strlen($data['almacenamiento']) < 3 || mb_strlen($data['almacenamiento']) > 80) {
            $errors['almacenamiento'] = I18n::t('val_storage');
        }
        if (!in_array($data['estado_actual'], self::ESTADOS_EQUIPO, true)) {
            $errors['estado_actual'] = I18n::t('val_status');
        }
        if (!self::isValidDate($data['fecha_ingreso'])) {
            $errors['fecha_ingreso'] = I18n::t('val_date');
        }

        return ['data' => $data, 'errors' => $errors];
    }

    public static function validateServicio(array $input): array
    {
        $data = [
            'equipo_id'          => filter_var($input['equipo_id'] ?? null, FILTER_VALIDATE_INT),
            'fecha_servicio'     => trim((string) ($input['fecha_servicio'] ?? '')),
            'tipo_servicio'      => trim((string) ($input['tipo_servicio'] ?? '')),
            'tecnico_asignado'   => trim((string) ($input['tecnico_asignado'] ?? '')),
            'insumos_utilizados' => trim((string) ($input['insumos_utilizados'] ?? '')),
            'costo'              => trim((string) ($input['costo'] ?? '')),
            'observaciones'      => trim((string) ($input['observaciones'] ?? '')),
        ];

        $errors = [];

        if ($data['equipo_id'] === false || $data['equipo_id'] < 1) {
            $errors['equipo_id'] = I18n::t('val_device_required');
        }
        if (!self::isValidDate($data['fecha_servicio'])) {
            $errors['fecha_servicio'] = I18n::t('val_date');
        }
        if (!in_array($data['tipo_servicio'], self::TIPOS_SERVICIO, true)) {
            $errors['tipo_servicio'] = I18n::t('val_service_type');
        }
        if (mb_strlen($data['tecnico_asignado']) < 3 || mb_strlen($data['tecnico_asignado']) > 80) {
            $errors['tecnico_asignado'] = I18n::t('val_tech');
        }
        if (mb_strlen($data['insumos_utilizados']) < 3 || mb_strlen($data['insumos_utilizados']) > 150) {
            $errors['insumos_utilizados'] = I18n::t('val_supplies');
        }
        if (!is_numeric($data['costo']) || (float) $data['costo'] < 0 || (float) $data['costo'] > 999999.99) {
            $errors['costo'] = I18n::t('val_cost');
        } else {
            $data['costo'] = number_format((float) $data['costo'], 2, '.', '');
        }
        if (mb_strlen($data['observaciones']) > 1000) {
            $errors['observaciones'] = I18n::t('val_notes');
        }

        return ['data' => $data, 'errors' => $errors];
    }

    public static function isValidDate(string $date): bool
    {
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }
}