<?php
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$username = $data["username"] ?? "";
$signature = $data["signature"] ?? "";

if (!$username || !$signature) {
    echo json_encode(["message" => "POST JSON required"]);
    exit;
}

if (strpos($signature, $username) !== false) {
    $token = base64_encode("admin-session-allowed");
    echo json_encode([
        "message" => "Admin access granted!",
        "token" => $token
    ]);
} else {
    echo json_encode(["message" => "Access denied. Signature invalid."]);
}
