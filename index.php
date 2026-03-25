<?php

header("Content-Type: application/json");

require "config/database.php";
require "models/User.php";
require "controllers/UserController.php";

$db = new Database();
$conn = $db->connect();

$userModel = new User($conn);
$userController = new UserController($userModel);

$request = $_SERVER['REQUEST_METHOD'];

switch($request) {

    case 'GET':
        $userController->index();
        break;

    case 'POST':
        $userController->store();
        break;

    default:
        echo json_encode(["message" => "Invalid request"]);
}