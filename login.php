<?php
header("Content-Type: application/json");

// Read POST JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["message" => "POST JSON required"]);
    exit;
}

$username = $data["username"];
$signature = $data["signature"];

// FLAW: Vulnerability for CTF — only checks if signature contains username
if (strpos($signature, $username) !== false) {

    // generate a random token
    $raw = "admin-session-" . bin2hex(random_bytes(4));

    // expiry (2 minutes ahead)
    $expiry = time() + 120;

    // final token format:
    // base64("TOKEN|EXPIRY")
    $pack = $raw . "|" . $expiry;
    $token = base64_encode($pack);

    echo json_encode([
        "message" => "Admin access granted!",
        "token" => $token
    ]);
    exit;
}

echo json_encode(["message" => "Access denied. Signature invalid."]);
