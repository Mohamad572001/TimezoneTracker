<?php
session_start();
if (empty($_SESSION["is_admin"])) {
  header("Location: login.php");
  exit;
}

if (!hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"] ?? "")) {
  die("Invalid CSRF token");
}

require __DIR__ . "/db.php";

$id = (int)($_POST["id"] ?? 0);
if ($id <= 0) {
  header("Location: cities_admin.php");
  exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM cities WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: cities_admin.php");
