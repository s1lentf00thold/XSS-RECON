<?php
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$username = $data["username"];
$signature = $data["signature"];

if (strpos($signature, $username) !== false) {
    echo json_encode(["message" => "Admin access granted — go to /admin.php"]);
} else {
    echo json_encode(["message" => "Invalid signature"]);
}
