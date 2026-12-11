<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
start_secure_session();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token= $_POST['csrf_token'] ?? null;
    $username=is_string($_POST['username'] ?? null) ? trim($_POST['username']):'';
  $password= is_string($_POST['password'] ?? null)? $_POST['password']: '';
    if(!is_string($token)||!csrf_validate($token)) {
     http_response_code(403);
     $error = 'Invalid CSRF token.';}
         else {$user=user_find($username);
        if ($user!==null&& $password !==''&&strlen($password)<= 72
            && !str_contains($password,"\0")&&password_verify($password, $user['password_hash']))
          {session_regenerate_id(true);
            $_SESSION['user_id'] =$user['id'];
        $_SESSION['username']= $user['username'];
           unset($_SESSION['csrf_token']);
        header('Location: dashboard.php', true, 302);
       exit;}
        $error='Invalid username or password.';}}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login</title></head>
<body>  <h1>Login</h1>
  <p><?= htmlspecialchars($error, ENT_QUOTES,'UTF-8') ?></p>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(),ENT_QUOTES,'UTF-8') ?>">
    <label>Username <input name="username" required></label>
    <br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Login</button></form>
  <p><a href="register.php">Register</a></p>
</body> </html>

