<?php
header("Content-Type: application/json");

$raw = file_get_contents("php://input");
if (!$raw) {
    echo json_encode(["message" => "POST JSON required"]);
    exit;
}

$data = json_decode($raw, true);
if (!$data) {
    echo json_encode(["message" => "Invalid JSON"]);
    exit;
}

$username = $data["username"] ?? "";
$signature = $data["signature"] ?? "";

// VULNERABLE CHECK INSIDE ONLY
if (strpos($signature, $username) !== false) {
    echo json_encode(["message" => "Admin access granted. Visit /admin.php"]);
} else {
    echo json_encode(["message" => "Access denied. Signature invalid."]);
}
