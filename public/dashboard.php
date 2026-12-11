<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/csrf.php';
start_secure_session();
if (!isset($_SESSION['user_id'])) {header('Location: login.php',true,302);
    exit;}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
</head>
<body>
  <h1>Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($_SESSION['username'],ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8') ?>.</p>
  <p><a href="logout.php">Logout</a></p>
</body>
</html>

