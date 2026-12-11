<?php
declare(strict_types=1);
function start_secure_session(): void
{if (session_status() !== PHP_SESSION_ACTIVE) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_set_cookie_params([
            'path' => '/',
            'httponly' =>true,
            'secure' =>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite'=>'Lax']);
  session_start();}}

function csrf_token():string{start_secure_session();

 if (!isset($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32));  }
  return $_SESSION['csrf_token'];}
function csrf_validate(?string $token): bool{
    start_secure_session();
    return $token!== null &&isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);}

