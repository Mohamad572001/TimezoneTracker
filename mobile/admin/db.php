<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mobile";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  die("DB connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
