<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
start_secure_session();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!is_string($token) || !csrf_validate($token)) 
      { http_response_code(403);
        $error ='Invalid CSRF token.';} 
        elseif ($username==='' || strlen($username) > 50 || $password === ''
        || strlen($password) > 72 || str_contains($password, "\0")) {
        $error='Invalid username or password.';
    } elseif (user_create($username, $password)) 
        {header('Location: login.php', true, 303);exit;} 
        
    else {$error = 'Registration failed.';}}
?>
<!DOCTYPE html>
<html lang="en">
<head>  <meta charset="utf-8">
  <title>Register</title></head>
<body>
  <h1>Register</h1>
  <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <form method="post" action="register.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
    <label>Username <input name="username" required></label>
    <br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
 <p><a href="login.php">Login</a></p>
</body>
</html>
