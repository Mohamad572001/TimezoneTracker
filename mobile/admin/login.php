<?php
session_start();

$ADMIN_USER = "admin";
$ADMIN_PASS = "123456"; // change this

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $u = $_POST["username"] ?? "";
  $p = $_POST["password"] ?? "";

  if ($u === $ADMIN_USER && $p === $ADMIN_PASS) {
    $_SESSION["is_admin"] = true;
    header("Location: cities_admin.php");
    exit;
  }

  $error = "Wrong username or password";
}
?>
<!doctype html>
<html>
<body>
  <h2>Admin Login</h2>
  <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
  <form method="post">
    <input name="username" placeholder="username" required>
    <input name="password" type="password" placeholder="password" required>
    <button type="submit">Login</button>
  </form>
</body>
</html>
