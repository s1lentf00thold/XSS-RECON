<?php
header("Content-Type: application/json");

// require ?token=xxxxx
if (!isset($_GET["token"])) {
    echo json_encode(["error" => "No token provided"]);
    exit;
}

$raw = base64_decode($_GET["token"]);
if (!$raw || strpos($raw, "|") === false) {
    echo json_encode(["error" => "Invalid token format"]);
    exit;
}

list($role, $expiry) = explode("|", $raw);

// Must be admin
if ($role !== "admin") {
    echo json_encode(["error" => "Invalid role"]);
    exit;
}

// Must NOT be expired
if (time() > intval($expiry)) {
    echo json_encode(["error" => "Token expired"]);
    exit;
}

// If valid — calculate encoded flag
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
    "expires_in" => $expiry - time(),
    "encoded_flag" => $encoded
]);
?>
