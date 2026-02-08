<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "service_hp";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("database connection failed: " . mysqli_connect_error());
}
