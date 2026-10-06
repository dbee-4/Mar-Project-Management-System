<?php

class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Execute a prepared SQL query.
     */
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement;
    }

    /**
     * Get one record.
     */
    protected function fetch(string $sql, array $params = []): ?array
    {
        $statement = $this->query($sql, $params);

        $result = $statement->fetch();

        return $result !== false ? $result : null;
    }

    /**
     * Get multiple records.
     */
    protected function fetchAll(string $sql, array $params = []): array
    {
        $statement = $this->query($sql, $params);

        return $statement->fetchAll();
    }

    /**
     * Get the ID of the last inserted record.
     */
    protected function lastInsertId(): string
    {
        return $this->db->lastInsertId();
    }
}