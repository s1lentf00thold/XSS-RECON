<?php
// simple router for Railway shared hosting

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === "/state.php") require "state.php";
else if ($path === "/login.php") require "login.php";
else if ($path === "/admin.php") require "admin.php";
else readfile("public/index.html");
