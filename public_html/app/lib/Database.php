<?php
/**
 * Envoltorio mínimo sobre PDO. Todas las consultas usan sentencias
 * preparadas para evitar inyección SQL.
 */
final class Database
{
    private PDO $pdo;
    private string $driver;

    public function __construct(array $cfg)
    {
        $this->driver = $cfg['driver'] ?? 'mysql';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        if ($this->driver === 'sqlite') {
            $this->pdo = new PDO('sqlite:' . $cfg['sqlite_path'], null, null, $options);
            $this->pdo->exec('PRAGMA foreign_keys = ON');
            return;
        }

        $this->pdo = self::connect($cfg, $options);
        // Modo estricto aunque el hosting no lo traiga: un valor que no cabe es un error, nunca se recorta en silencio
        $this->pdo->exec("SET SESSION time_zone = '" . date('P') . "', sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");
    }

    /**
     * Conecta con MySQL. En hosting compartido, cuando llegan muchas visitas al mismo tiempo el servidor
     * rechaza conexiones por un instante: se reintenta (menos de 2 s en total) antes de mostrar un error.
     * Un error de clave o de nombre de la base no se reintenta.
     */
    private static function connect(array $cfg, array $options): PDO
    {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $cfg['host'], (int) ($cfg['port'] ?? 3306), $cfg['database'], $cfg['charset'] ?? 'utf8mb4');
        // 1040 y 1203: demasiadas conexiones · 1226: límite del usuario · 2002, 2006 y 2013: no se pudo conectar o se cortó
        $temporary = [1040, 1203, 1226, 2002, 2006, 2013];
        foreach ([60, 150, 300, 500, 800, 0] as $wait) {
            try {
                return new PDO($dsn, $cfg['username'], $cfg['password'], $options);
            } catch (PDOException $e) {
                if ($wait === 0 || !in_array((int) $e->getCode(), $temporary, true)) {
                    throw $e;
                }
                usleep(($wait + random_int(0, 60)) * 1000); // Pausa variable: evita que todas reintenten a la vez
            }
        }
        throw new RuntimeException('Sin conexión con la base de datos.');
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function driver(): string
    {
        return $this->driver;
    }

    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $name = is_int($key) ? $key + 1 : (str_starts_with($key, ':') ? $key : ':' . $key);
            $type = match (true) {
                is_int($value)  => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_BOOL,
                $value === null => PDO::PARAM_NULL,
                default         => PDO::PARAM_STR,
            };
            $stmt->bindValue($name, $value, $type);
        }
        $stmt->execute();
        return $stmt;
    }

    public function fetch(string $sql, array $params = []): ?array
    {
        $row = $this->query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    public function fetchColumn(string $sql, array $params = []): mixed
    {
        $value = $this->query($sql, $params)->fetchColumn();
        return $value === false ? null : $value;
    }

    public function insert(string $table, array $data): int
    {
        $cols = array_keys($data);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->ident($table),
            implode(', ', array_map([$this, 'ident'], $cols)),
            implode(', ', array_map(fn ($c) => ':' . $c, $cols))
        );
        $this->query($sql, $data);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $sets = [];
        $params = [];
        foreach ($data as $col => $value) {
            $sets[] = $this->ident($col) . ' = :set_' . $col;
            $params['set_' . $col] = $value;
        }
        $sql = sprintf('UPDATE %s SET %s WHERE %s', $this->ident($table), implode(', ', $sets), $where);
        return $this->query($sql, $params + $whereParams)->rowCount();
    }

    public function delete(string $table, string $where, array $params = []): int
    {
        return $this->query(sprintf('DELETE FROM %s WHERE %s', $this->ident($table), $where), $params)->rowCount();
    }

    /** Ejecuta $fn dentro de una transacción y la revierte si algo falla. */
    public function transaction(callable $fn): mixed
    {
        if ($this->pdo->inTransaction()) {
            return $fn($this); // Transacción anidada: se une a la actual
        }
        $this->pdo->beginTransaction();
        try {
            $result = $fn($this);
            $this->pdo->commit();
            return $result;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Ejecuta $fn sin que otra petición pueda estar dentro del mismo bloque con alguno de esos nombres.
     * Para reglas que dependen de contar filas (límites, primera compra): dos compras a la vez no se las saltan.
     */
    public function exclusive(array $names, callable $fn): mixed
    {
        if ($this->driver !== 'mysql') {
            return $fn();
        }
        $names = array_values(array_unique(array_map(fn ($n) => 'ne:' . md5((string) $n), $names)));
        sort($names); // Siempre en el mismo orden: dos peticiones no se bloquean entre sí
        $held = [];
        try {
            foreach ($names as $name) {
                if ((int) $this->fetchColumn('SELECT GET_LOCK(?, 10)', [$name]) !== 1) {
                    throw new RuntimeException('No se obtuvo el turno para una operación exclusiva.');
                }
                $held[] = $name;
            }
            return $fn();
        } finally {
            foreach (array_reverse($held) as $name) {
                $this->query('SELECT RELEASE_LOCK(?)', [$name])->fetch();
            }
        }
    }

    /** Valida nombres de tabla/columna (solo letras, números y guion bajo). */
    private function ident(string $name): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException('Identificador SQL no válido: ' . $name);
        }
        return $name;
    }
}
