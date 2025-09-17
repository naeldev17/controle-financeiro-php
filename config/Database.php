<?php

class Database
{
    private $host = '127.0.0.1';
    private $dbname = 'postgres';
    private $username = 'postgres';
    private $password = '';
    private $connection;

    public function connect()
    {
        $this->connection = null;

        try {
            $dsn = "pgsql:host={$this->host};dbname={$this->dbname}";

            $this->connection = new PDO($dsn, $this->username, $this->password);

            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            echo "Erro de conexão: " . $e > getMessage();
        }

        return $this->connection;

    }
}

$database = new Database();
$dbConnection = $database->connect();

if ($dbConnection) {
    echo "Conexão com o PostgreSQL bem-sucedida! ";
}

