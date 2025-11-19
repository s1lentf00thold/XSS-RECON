<?php
header("Content-Type: application/json");

$seed = "A7k19XQ";

echo json_encode([
    "status" => "ok",
    "hash" => sha1($seed)
]);
