<?php
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["message" => "POST JSON required"]);
    exit;
}

$username = $data["username"];
$signature = $data["signature"];

// FLAW: only checks if signature contains username
if (strpos($signature, $username) !== false) {
    echo json_encode(["message" => "Admin access granted. Visit /admin.php"]);
} else {
    echo json_encode(["message" => "Access denied. Signature invalid."]);
}
