<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function require_login(): void {
  if (empty($_SESSION['active'])) {
    header('Location: /admin/index.php'); // login
    exit;
  }
}
