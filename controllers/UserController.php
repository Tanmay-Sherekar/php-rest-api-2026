<?php

class UserController {
    private $user;

    public function __construct($user) {
        $this->user = $user;
    }

    public function index() {
        $stmt = $this->user->getUsers();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => true,
            "data" => $users
        ]);
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if($this->user->createUser($data)) {
            echo json_encode(["status" => true, "message" => "User created"]);
        } else {
            echo json_encode(["status" => false, "message" => "Failed"]);
        }
    }
}