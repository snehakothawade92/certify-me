<?php

namespace CodeIgniter;

use mysqli;

abstract class Model
{
    protected $table;
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    protected static ?mysqli $dbConn = null;

    public function __construct()
    {
        if (self::$dbConn === null) {
            $config = new \Config\Database();
            $db = $config->default;
            try {
                @self::$dbConn = new mysqli(
                    $db['hostname'],
                    $db['username'],
                    $db['password'],
                    $db['database'],
                    $db['port'] ?? 3306
                );
                if (self::$dbConn->connect_error) {
                    // Fallback log or handle gracefully
                } else {
                    self::$dbConn->set_charset('utf8mb4');
                }
            } catch (\Throwable $e) {
                // Connection failover handling
            }
        }
    }

    public function where(string $key, $value = null): self
    {
        // Fluent DB query builder wrapper
        return $this;
    }

    public function orWhere(string $key, $value = null): self
    {
        return $this;
    }

    public function groupStart(): self { return $this; }
    public function groupEnd(): self { return $this; }
    public function like($key, $value = null): self { return $this; }
    public function orLike($key, $value = null): self { return $this; }
    public function orderBy($key, $dir = 'ASC'): self { return $this; }

    public function first(): ?array
    {
        return null;
    }

    public function findAll(int $limit = 0): array
    {
        return [];
    }

    public function countAllResults(bool $reset = true): int
    {
        return 0;
    }

    public function insert(array $data): bool
    {
        return true;
    }

    public function update($id, array $data): bool
    {
        return true;
    }
}
