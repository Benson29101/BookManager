<?php
class Database
{
    private string $host = 'localhost';
    private string $dbname = 'dblibreria';
    private string $user = 'root';
    private string $pass = '';
    private string $charset = 'utf8mb4';
    private ?PDO $pdo = null;

    public function getConnection(): PDO
    {
        if ($this->pdo === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
                $this->pdo = new PDO($dsn, $this->user, $this->pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die('[!] Error de conexión: ' . $e->getMessage());
            }
        }
        return $this->pdo;
    }
}