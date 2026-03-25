<?php

class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getUsers() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function createUser($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (name, email, password) 
                  VALUES (:name, :email, :password)";
                  
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ":name" => $data['name'],
            ":email" => $data['email'],
            ":password" => password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }
}