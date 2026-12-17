<?php

namespace Application\Model;

use PDO;
use PDOException;

class Model
{
    protected PDO $connection;

    public function __construct()
    {
        if(!isset($this->connection)){
            global $dbUsername, 
                $dbPassword, 
                $dbHost, 
                $dbName,
                $dbCharset,
                $dbOptions;

            try{
                $this->connection = new PDO(
                    "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset",
                    $dbUsername,
                    $dbPassword,
                    $dbOptions
                );
            } catch(PDOException $e){
                echo 'There is a problem in connection: ';
                echo $e->getMessage();
            }
        }
    }
}