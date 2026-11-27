<?php

class ServicioModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Consulta INNER JOIN entre servicios_mantenimiento (entidad debil) y equipos (entidad fuerte)
     * con busqueda, filtros combinados y paginacion.
     */
    public function paginateWithEquipos(array $filters, int $page = 1, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $term = '%' . $filters['q'] . '%';
            $where[] = '(e.numero_serie LIKE :q1 OR e.cliente_nombre LIKE :q2 OR e.modelo LIKE :q3 OR s.tecnico_asignado LIKE :q4 OR s.insumos_utilizados LIKE :q5)';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
            $params[':q4'] = $term;
            $params[':q5'] = $term;
        }

        if (!empty($filters['tipo_servicio'])) {
            $where[] = 's.tipo_servicio = :tipo_servicio';
            $params[':tipo_servicio'] = $filters['tipo_servicio'];
        }

        if (!empty($filters['tecnico_asignado'])) {
            $where[] = 's.tecnico_asignado = :tecnico_asignado';
            $params[':tecnico_asignado'] = $filters['tecnico_asignado'];
        }

        if (!empty($filters['equipo_id'])) {
            $where[] = 's.equipo_id = :equipo_id';
            $params[':equipo_id'] = (int) $filters['equipo_id'];
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // 1. Conteo total sobre el INNER JOIN
        $countSql = "
            SELECT COUNT(*)
            FROM servicios_mantenimiento s
            INNER JOIN equipos e ON s.equipo_id = e.equipo_id
            {$whereSql}
        ";
        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        // 2. Consulta INNER JOIN paginada visible directamente en la aplicacion web
        $sql = "
            SELECT
                s.equipo_id,
                s.num_servicio,
                CONCAT('EQ-', s.equipo_id, '-S', s.num_servicio) AS folio_servicio,
                s.fecha_servicio,
                s.tipo_servicio,
                s.tecnico_asignado,
                s.insumos_utilizados,
                s.costo,
                s.observaciones,
                e.numero_serie,
                e.cliente_nombre,
                e.tipo_equipo,
                e.marca,
                e.modelo,
                e.estado_actual
            FROM servicios_mantenimiento s
            INNER JOIN equipos e ON s.equipo_id = e.equipo_id
            {$whereSql}
            ORDER BY s.fecha_servicio DESC, s.equipo_id DESC, s.num_servicio DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $type = $key === ':equipo_id' ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $val, $type);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'rows'       => $stmt->fetchAll(),
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => $totalPages,
        ];
    }

    public function find(int $equipoId, int $numServicio): ?array
    {
        $sql = '
            SELECT
                s.*,
                e.numero_serie,
                e.cliente_nombre,
                e.marca,
                e.modelo,
                e.fecha_ingreso
            FROM servicios_mantenimiento s
            INNER JOIN equipos e ON s.equipo_id = e.equipo_id
            WHERE s.equipo_id = :equipo_id AND s.num_servicio = :num_servicio
        ';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':equipo_id'    => $equipoId,
            ':num_servicio' => $numServicio,
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Inserta un registro en la entidad debil calculando el siguiente num_servicio
     * dentro de una transaccion para garantizar la integridad de la PK compuesta.
     */
    public function create(array $data): int
    {
        $this->pdo->beginTransaction();
        try {
            $nextStmt = $this->pdo->prepare(
                'SELECT COALESCE(MAX(num_servicio), 0) + 1 FROM servicios_mantenimiento WHERE equipo_id = :equipo_id FOR UPDATE'
            );
            $nextStmt->execute([':equipo_id' => (int) $data['equipo_id']]);
            $nextNum = (int) $nextStmt->fetchColumn();

            $sql = '
                INSERT INTO servicios_mantenimiento (
                    equipo_id, num_servicio, fecha_servicio, tipo_servicio,
                    tecnico_asignado, insumos_utilizados, costo, observaciones
                ) VALUES (
                    :equipo_id, :num_servicio, :fecha_servicio, :tipo_servicio,
                    :tecnico_asignado, :insumos_utilizados, :costo, :observaciones
                )
            ';

            $insertStmt = $this->pdo->prepare($sql);
            $insertStmt->execute([
                ':equipo_id'          => (int) $data['equipo_id'],
                ':num_servicio'       => $nextNum,
                ':fecha_servicio'     => $data['fecha_servicio'],
                ':tipo_servicio'      => $data['tipo_servicio'],
                ':tecnico_asignado'   => $data['tecnico_asignado'],
                ':insumos_utilizados' => $data['insumos_utilizados'],
                ':costo'              => $data['costo'],
                ':observaciones'      => $data['observaciones'] !== '' ? $data['observaciones'] : null,
            ]);

            $this->pdo->commit();
            return $nextNum;
        } catch (Throwable $ex) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $ex;
        }
    }

    public function update(int $equipoId, int $numServicio, array $data): int
    {
        $sql = '
            UPDATE servicios_mantenimiento SET
                fecha_servicio     = :fecha_servicio,
                tipo_servicio      = :tipo_servicio,
                tecnico_asignado   = :tecnico_asignado,
                insumos_utilizados = :insumos_utilizados,
                costo              = :costo,
                observaciones      = :observaciones
            WHERE equipo_id = :equipo_id AND num_servicio = :num_servicio
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':fecha_servicio'     => $data['fecha_servicio'],
            ':tipo_servicio'      => $data['tipo_servicio'],
            ':tecnico_asignado'   => $data['tecnico_asignado'],
            ':insumos_utilizados' => $data['insumos_utilizados'],
            ':costo'              => $data['costo'],
            ':observaciones'      => $data['observaciones'] !== '' ? $data['observaciones'] : null,
            ':equipo_id'          => $equipoId,
            ':num_servicio'       => $numServicio,
        ]);

        return $stmt->rowCount();
    }

    public function delete(int $equipoId, int $numServicio): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM servicios_mantenimiento WHERE equipo_id = :equipo_id AND num_servicio = :num_servicio'
        );
        $stmt->execute([
            ':equipo_id'    => $equipoId,
            ':num_servicio' => $numServicio,
        ]);
        return $stmt->rowCount() > 0;
    }

    public function getDistinctTechnicians(): array
    {
        $stmt = $this->pdo->query('SELECT DISTINCT tecnico_asignado FROM servicios_mantenimiento ORDER BY tecnico_asignado ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getStats(): array
    {
        $sql = '
            SELECT
                COUNT(*) AS total,
                COALESCE(SUM(costo), 0) AS ingresos,
                COALESCE(AVG(costo), 0) AS promedio
            FROM servicios_mantenimiento
        ';
        return $this->pdo->query($sql)->fetch() ?: ['total' => 0, 'ingresos' => 0, 'promedio' => 0];
    }
}