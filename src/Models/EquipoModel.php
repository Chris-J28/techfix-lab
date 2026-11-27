<?php

class EquipoModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Consulta paginada con busqueda multicriterio y filtros combinados.
     */
    public function paginate(array $filters, int $page = 1, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $term = '%' . $filters['q'] . '%';
            $where[] = '(e.numero_serie LIKE :q1 OR e.cliente_nombre LIKE :q2 OR e.modelo LIKE :q3 OR e.procesador LIKE :q4)';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
            $params[':q4'] = $term;
        }

        if (!empty($filters['tipo_equipo'])) {
            $where[] = 'e.tipo_equipo = :tipo_equipo';
            $params[':tipo_equipo'] = $filters['tipo_equipo'];
        }

        if (!empty($filters['marca'])) {
            $where[] = 'e.marca = :marca';
            $params[':marca'] = $filters['marca'];
        }

        if (!empty($filters['estado_actual'])) {
            $where[] = 'e.estado_actual = :estado_actual';
            $params[':estado_actual'] = $filters['estado_actual'];
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // 1. Conteo total para calcular paginas
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM equipos e {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        // 2. Consulta paginada incluyendo conteo de servicios de la entidad debil
        $sql = "
            SELECT
                e.*,
                (SELECT COUNT(*) FROM servicios_mantenimiento s WHERE s.equipo_id = e.equipo_id) AS total_servicios
            FROM equipos e
            {$whereSql}
            ORDER BY e.equipo_id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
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

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM equipos WHERE equipo_id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsSerial(string $serial, ?int $ignoreId = null): bool
    {
        if ($ignoreId !== null) {
            $stmt = $this->pdo->prepare(
                'SELECT COUNT(*) FROM equipos WHERE numero_serie = :serie AND equipo_id <> :id'
            );
            $stmt->execute([':serie' => $serial, ':id' => $ignoreId]);
        } else {
            $stmt = $this->pdo->prepare(
                'SELECT COUNT(*) FROM equipos WHERE numero_serie = :serie'
            );
            $stmt->execute([':serie' => $serial]);
        }

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $sql = '
            INSERT INTO equipos (
                numero_serie, cliente_nombre, cliente_telefono,
                tipo_equipo, marca, modelo, procesador,
                ram_gb, almacenamiento, estado_actual, fecha_ingreso
            ) VALUES (
                :numero_serie, :cliente_nombre, :cliente_telefono,
                :tipo_equipo, :marca, :modelo, :procesador,
                :ram_gb, :almacenamiento, :estado_actual, :fecha_ingreso
            )
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':numero_serie'     => $data['numero_serie'],
            ':cliente_nombre'   => $data['cliente_nombre'],
            ':cliente_telefono' => $data['cliente_telefono'],
            ':tipo_equipo'      => $data['tipo_equipo'],
            ':marca'            => $data['marca'],
            ':modelo'           => $data['modelo'],
            ':procesador'       => $data['procesador'],
            ':ram_gb'           => (int) $data['ram_gb'],
            ':almacenamiento'   => $data['almacenamiento'],
            ':estado_actual'    => $data['estado_actual'],
            ':fecha_ingreso'    => $data['fecha_ingreso'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        $sql = '
            UPDATE equipos SET
                numero_serie     = :numero_serie,
                cliente_nombre   = :cliente_nombre,
                cliente_telefono = :cliente_telefono,
                tipo_equipo      = :tipo_equipo,
                marca            = :marca,
                modelo           = :modelo,
                procesador       = :procesador,
                ram_gb           = :ram_gb,
                almacenamiento   = :almacenamiento,
                estado_actual    = :estado_actual,
                fecha_ingreso    = :fecha_ingreso
            WHERE equipo_id = :id
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':numero_serie'     => $data['numero_serie'],
            ':cliente_nombre'   => $data['cliente_nombre'],
            ':cliente_telefono' => $data['cliente_telefono'],
            ':tipo_equipo'      => $data['tipo_equipo'],
            ':marca'            => $data['marca'],
            ':modelo'           => $data['modelo'],
            ':procesador'       => $data['procesador'],
            ':ram_gb'           => (int) $data['ram_gb'],
            ':almacenamiento'   => $data['almacenamiento'],
            ':estado_actual'    => $data['estado_actual'],
            ':fecha_ingreso'    => $data['fecha_ingreso'],
            ':id'               => $id,
        ]);

        return $stmt->rowCount();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM equipos WHERE equipo_id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function getDistinctBrands(): array
    {
        $stmt = $this->pdo->query('SELECT DISTINCT marca FROM equipos ORDER BY marca ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getAllForSelect(): array
    {
        $sql = '
            SELECT equipo_id, numero_serie, cliente_nombre, marca, modelo, fecha_ingreso
            FROM equipos
            ORDER BY equipo_id DESC
        ';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getStats(): array
    {
        $sql = "
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN estado_actual IN ('Recibido', 'En Diagnostico', 'En Reparacion') THEN 1 ELSE 0 END) AS activos,
                SUM(CASE WHEN estado_actual IN ('Listo', 'Entregado') THEN 1 ELSE 0 END) AS completados
            FROM equipos
        ";
        return $this->pdo->query($sql)->fetch() ?: ['total' => 0, 'activos' => 0, 'completados' => 0];
    }
}