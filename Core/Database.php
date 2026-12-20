<?php

namespace Core;

use PDO;

// Connect to the database, and execute a query
class Database {
    public $connection; 

    public $statement;

    public function __construct($config, $username = 'root', $password = '')
    {
        //connect to our MySQL database.
        $dsn = 'mysql:' . http_build_query($config, '', ';'); //this built in function will generate the $dsn string for us: "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4";
        

        $this->connection = new PDO($dsn, $username, $password, [
            \PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC//give my the result as an associative array rather than an index array
        ]);
    }

    public function query($query, $params = [])
    {
        $this->statement = $this->connection->prepare($query);

        $this->statement->execute($params);
        
        return $this;//return a PDOStatment so i can work with this and fetch
    }

    public function find(){
        return $this->statement->fetch();
    }

    public function findOrFail(){
        $result = $this->find();
        if(!$result){
            abort();
        }

        return $result;
    }

    public function get(){
        return $this->statement->fetchAll();
    }
}
