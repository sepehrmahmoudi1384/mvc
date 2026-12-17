<?php

namespace Application\Model;

use PDO;
use PDOException;

class Model
{
    protected ?PDO $connection;

    public function __construct()
    {
        if (!isset($this->connection)) {
            global $dbUsername,
                $dbPassword,
                $dbHost,
                $dbName,
                $dbCharset,
                $dbOptions;

            try {
                $this->connection = new PDO(
                    "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset",
                    $dbUsername,
                    $dbPassword,
                    $dbOptions
                );
            } catch (PDOException $e) {
                echo 'There is a problem in connection: ';
                echo $e->getMessage();
                exit;
            }
        }
    }

    protected function query(string $query, $values = null)
    {
        try {
            if ($values == null) {
                return $this->connection->query($query);
            } else {
                $stmt = $this->connection->prepare($query);
                $stmt->execute($values);
                return $stmt;
            }
        } catch (PDOException $e) {
            echo 'There is a problem in query from database: ';
            echo $e->getMessage();
            exit;
        }
    }

    protected function execute(string $query, $values = null)
    {
        try {
            if ($values == null) {
                $this->connection->exec($query);
            } else {
                $stmt = $this->connection->prepare($query);
                $stmt->execute($values);
                return true;
            }
        } catch (PDOException $e) {
            echo 'There is a problem in executing command in database: ';
            echo $e->getMessage();
            exit;
        }
    }

    protected function closeConnection()
    {
        $this->connection = null;
    }
}
