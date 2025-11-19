<?php
header("Content-Type: application/json");

if (!isset($_GET["token"])) {
    echo json_encode(["error" => "No token provided"]);
    exit;
}

if (base64_decode($_GET["token"]) !== "admin-session-allowed") {
    echo json_encode(["error" => "Invalid or expired token"]);
    exit;
}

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
