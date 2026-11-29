<?php
// Alamat dimulai dari akar project (jalankan: php -S localhost:8000 dari folder project)
const LOGIN_URL = '/pages/users/login.php';
const FORBIDDEN_URL = '/pages/errors/403.php';
const ADMIN_HOME_URL = '/pages/admins/dashboard.php';
const USER_HOME_URL = '/pages/users/home.php';

function startSession()
{
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
}

function isLoggedIn()
{
  startSession();
  return isset($_SESSION['user']['id']);
}

function getAuthUser()
{
  startSession();
  return $_SESSION['user'] ?? null;
}

function hasRole(array $roles)
{
  $user = getAuthUser();

  return $user !== null &&
    in_array($user['role'], $roles, true);
}

// Halaman login dan register: hanya untuk tamu
function requireGuest()
{
  if (isLoggedIn()) {
    header('Location: ' . (hasRole(['admin']) ? ADMIN_HOME_URL : USER_HOME_URL));
    exit;
  }
}

function requireAuth()
{
  if (!isLoggedIn()) {
    $_SESSION['errors'] = ['login' => "Silakan login dulu"];

    header('Location: ' . LOGIN_URL);
    exit;
  }
}

function requireRole(array $roles)
{
  requireAuth();

  if (!hasRole($roles)) {
    header('Location: ' . FORBIDDEN_URL);
    exit;
  }
}
