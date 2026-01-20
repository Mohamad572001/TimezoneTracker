<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204);
  exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "mobile";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  http_response_code(500);
  echo json_encode([
    "status" => "error",
    "message" => "DB connection failed",
    "debug" => mysqli_connect_error()
  ]);
  exit;
}

mysqli_set_charset($conn, "utf8mb4");

$sql = "SELECT id, name, timezone, image_asset FROM cities ORDER BY name ASC";
$res = mysqli_query($conn, $sql);

if (!$res) {
  http_response_code(500);
  echo json_encode([
    "status" => "error",
    "message" => "Query failed",
    "debug" => mysqli_error($conn)
  ]);
  mysqli_close($conn);
  exit;
}

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
  // Ensure keys exist (avoid null crashes in Flutter)
  $data[] = [
    "id" => $row["id"],
    "name" => $row["name"],
    "timezone" => $row["timezone"],
    "image_asset" => $row["image_asset"] ?? ""
  ];
}

echo json_encode(["status" => "success", "data" => $data]);

mysqli_free_result($res);
mysqli_close($conn);
?>