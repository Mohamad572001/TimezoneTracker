<?php
session_start();
if (empty($_SESSION["is_admin"])) {
  header("Location: login.php");
  exit;
}

require __DIR__ . "/db.php";

/* CSRF token */
if (empty($_SESSION["csrf"])) {
  $_SESSION["csrf"] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION["csrf"];

/* ADD or UPDATE */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
    die("Invalid CSRF token");
  }

  $id = (int)($_POST["id"] ?? 0);
  $name = trim($_POST["name"] ?? "");
  $timezone = trim($_POST["timezone"] ?? "");
  $image_asset = trim($_POST["image_asset"] ?? ""); // ex: beirut.png

  if ($name === "" || $timezone === "" || $image_asset === "") {
    die("All fields required");
  }

  if ($id > 0) {
    // UPDATE
    $stmt = mysqli_prepare($conn, "UPDATE cities SET name=?, timezone=?, image_asset=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $name, $timezone, $image_asset, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  } else {
    // INSERT
    $stmt = mysqli_prepare($conn, "INSERT INTO cities (name, timezone, image_asset) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $timezone, $image_asset);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  }

  header("Location: cities_admin.php");
  exit;
}

/* LOAD city for editing (optional) */
$editCity = null;
if (isset($_GET["edit"])) {
  $eid = (int)$_GET["edit"];
  $stmt = mysqli_prepare($conn, "SELECT id, name, timezone, image_asset FROM cities WHERE id=?");
  mysqli_stmt_bind_param($stmt, "i", $eid);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $editCity = mysqli_fetch_assoc($result);
  mysqli_stmt_close($stmt);
}

/* LIST cities */
$res = mysqli_query($conn, "SELECT id, name, timezone, image_asset FROM cities ORDER BY name ASC");
$cities = [];
while ($row = mysqli_fetch_assoc($res)) $cities[] = $row;
mysqli_free_result($res);
?>
<!doctype html>
<html>
<body>
  <h2>Cities Admin</h2>

  <h3><?php echo $editCity ? "Edit City" : "Add City"; ?></h3>
  <form method="post">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
    <input type="hidden" name="id" value="<?php echo (int)($editCity["id"] ?? 0); ?>">

    <input name="name" placeholder="City name"
      value="<?php echo htmlspecialchars($editCity["name"] ?? ""); ?>" required>

    <input name="timezone" placeholder="Timezone (e.g. Asia/Beirut)"
      value="<?php echo htmlspecialchars($editCity["timezone"] ?? ""); ?>" required>

    <input name="image_asset" placeholder="Image filename (e.g. beirut.png)"
      value="<?php echo htmlspecialchars($editCity["image_asset"] ?? ""); ?>" required>

    <button type="submit"><?php echo $editCity ? "Update" : "Add"; ?></button>
    <?php if ($editCity) echo '<a href="cities_admin.php">Cancel</a>'; ?>
  </form>

  <h3>All Cities</h3>
  <table border="1" cellpadding="6">
    <tr>
      <th>ID</th><th>Name</th><th>Timezone</th><th>Image</th><th>Actions</th>
    </tr>
    <?php foreach ($cities as $c): ?>
      <tr>
        <td><?php echo (int)$c["id"]; ?></td>
        <td><?php echo htmlspecialchars($c["name"]); ?></td>
        <td><?php echo htmlspecialchars($c["timezone"]); ?></td>
        <td><?php echo htmlspecialchars($c["image_asset"]); ?></td>
        <td>
          <a href="cities_admin.php?edit=<?php echo (int)$c["id"]; ?>">Edit</a>

          <form method="post" action="city_delete.php" style="display:inline">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>">
            <input type="hidden" name="id" value="<?php echo (int)$c["id"]; ?>">
            <button type="submit" onclick="return confirm('Delete this city?')">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
