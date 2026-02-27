<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class DatabaseException extends \RuntimeException
{
}

class Database
{
    private static ?self $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $config = config('database', []);
        $dsn = sprintf(
            '%s:host=%s;dbname=%s;charset=%s',
            $config['driver'] ?? 'mysql',
            $config['host'] ?? 'localhost',
            $config['dbname'] ?? '',
            $config['charset'] ?? 'utf8mb4'
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $config['user'] ?? '', $config['pass'] ?? '', $options);
        } catch (PDOException $exception) {
            log_error('DB Connection Error: ' . $exception->getMessage());
            throw new DatabaseException('Database connection failed');
        }
    }

    public static function getInstance(): self
    {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    public function commit(): void
    {
        $this->pdo->commit();
    }

    public function rollBack(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function query(string $sql, array $params = []): array
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            log_error('DB Query Error: ' . $exception->getMessage());
            throw new DatabaseException('Database query failed');
        }
    }

    public function execute(string $sql, array $params = []): bool
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $exception) {
            log_error('DB Execute Error: ' . $exception->getMessage());
            throw new DatabaseException('Database execute failed');
        }
    }

    public function insert(string $table, array $data): bool
    {
        $columns = array_keys($data);
        $placeholders = array_map(fn ($col) => ':' . $col, $columns);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        return $this->execute($sql, array_combine($placeholders, array_values($data)));
    }

    public function update(string $table, array $data, string $where, array $params = []): bool
    {
        $sets = [];
        foreach ($data as $column => $value) {
            $sets[] = $column . ' = :' . $column;
        }
        $sql = sprintf('UPDATE %s SET %s WHERE %s', $table, implode(', ', $sets), $where);
        $bindings = array_merge($params, array_combine(array_map(fn ($c) => ':' . $c, array_keys($data)), array_values($data)));

        return $this->execute($sql, $bindings);
    }

    public function delete(string $table, string $where, array $params = []): bool
    {
        $sql = sprintf('DELETE FROM %s WHERE %s', $table, $where);
        return $this->execute($sql, $params);
    }
}
