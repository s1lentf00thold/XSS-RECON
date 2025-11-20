<?php
header("Content-Type: application/json");

// Require GET parameter
if (!isset($_GET["token"])) {
    echo json_encode(["error" => "No token provided"]);
    exit;
}

$token = $_GET["token"];

// Try to decode base64
$decoded = base64_decode($token, true);

if (!$decoded || !str_contains($decoded, "|")) {
    echo json_encode(["error" => "Invalid token format"]);
    exit;
}

// split token into parts
list($session, $expiry) = explode("|", $decoded, 2);

// Check expiry
if (time() > intval($expiry)) {
    echo json_encode(["error" => "Token expired"]);
    exit;
}

// Must begin with "admin-session-"
if (!str_starts_with($session, "admin-session-")) {
    echo json_encode(["error" => "Invalid session token"]);
    exit;
}

// Now give encoded flag
$flag = "FA{QU4NTUM_R3G1STRY_CR4CK3D}";

function xorEnc($str, $key) {
    $out = "";
    for ($i = 0; $i < strlen($str); $i++) {
        $out .= chr(ord($str[$i]) ^ $key);
    }
    return $out;
}

$encoded = base64_encode(str_rot13(xorEnc($flag, 0x3A)));

echo json_encode([
    "admin" => true,
    "encoded_flag" => $encoded
]);
