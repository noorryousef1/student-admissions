<?php
class Database
{
    private string $host     = 'localhost';
    private string $dbname   = 'admissions_db';
    private string $username = 'root';
    private string $password = '';

    private ?PDO $pdo = null;

    public function connect(): PDO
    {
        if ($this->pdo === null) {

            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
            } catch (PDOException $e) {
                die('فشل الاتصال بقاعدة البيانات: ' . $e->getMessage());
            }
        }

        return $this->pdo;
    }
}
