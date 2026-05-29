<?php
class Database {
    private static ?Database$istance = null;
    private mysqli $connection;

    private function __construct(){
        $config = require __DIR__ . '/../config/database.php';

        $this -> connection = new mysqli(
            $config['host'],
            $config['user'],
            $config['password'],
            $config['database']
        );

        if($this -> connection -> connect_error){
            throw new RuntimeException("Connection failed: " . $this -> connection -> connect_error);
        }

        $this -> connection -> set_charset("utf8mb4");
    }

    public static function getInstance(): Database{
        if (self::$istance === null){
            self::$istance = new Database();
        }
        return self::$istance;
    }

    public function query(string $sql, string $types = "", array $params = []){
        $stmt = $this -> connection -> prepare($sql);
        if (!$stmt){
            throw new RuntimeException("Query preparation failed: " . $this -> connection -> error);
        }

        if (!empty($params)){
            $stmt -> bind_param($types, ...$params);
        }

        $stmt -> execute();
        $result = $stmt -> get_result();
        return $result ?: true;
    }

    public function lastInsertId(): int{
        return $this -> connection -> insert_id;
    }
}