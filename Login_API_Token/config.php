<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "api_login"; // ← ganti db_api menjadi api_login

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
