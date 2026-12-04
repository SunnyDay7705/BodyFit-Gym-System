<?php
/**
 * BODY FIT – Password Reset Utility
 * ─────────────────────────────────
 * Run this ONCE by visiting: http://localhost/bodyfit/reset_password.php
 * Then DELETE this file immediately after use.
 */

define('ROOT', __DIR__ . '/');
require_once ROOT . 'config/database.php';

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
$pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// ── Set passwords here ──────────────────────────────────────
$adminPassword  = 'Admin@123';
$memberPassword = 'Member@123';
// ────────────────────────────────────────────────────────────

$adminHash  = password_hash($adminPassword,  PASSWORD_BCRYPT);
$memberHash = password_hash($memberPassword, PASSWORD_BCRYPT);

// Update all admins
$pdo->prepare("UPDATE admins SET password = ?")->execute([$adminHash]);
$adminCount = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();

// Update all members
$pdo->prepare("UPDATE members SET password = ?")->execute([$memberHash]);
$memberCount = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();

// Show results
echo "<!DOCTYPE html><html><head>
<style>
  body { font-family: sans-serif; background: #2b1b42; color: #f4eefc; display:flex; align-items:center; justify-content:center; height:100vh; margin:0; }
  .box { background:#352353; border:1px solid #3f2d61; border-radius:12px; padding:2rem 2.5rem; max-width:480px; width:100%; }
  h2 { color:#d8b4fe; margin-bottom:1rem; }
  .item { background:#2a1a45; border-radius:8px; padding:0.75rem 1rem; margin-bottom:0.75rem; font-size:0.95rem; }
  .label { color:#b6a5d4; font-size:0.8rem; display:block; margin-bottom:0.2rem; }
  .warn { background:rgba(246,201,14,0.1); border:1px solid rgba(246,201,14,0.3); color:#f6c90e; border-radius:8px; padding:0.75rem 1rem; margin-top:1rem; font-size:0.85rem; }
  code { background:#2b1b42; padding:0.1rem 0.4rem; border-radius:4px; color:#d8b4fe; }
</style>
</head><body><div class='box'>
<h2>✅ Passwords Reset</h2>

<div class='item'>
  <span class='label'>Admins updated ({$adminCount})</span>
  <strong>Password:</strong> <code>{$adminPassword}</code>
</div>

<div class='item'>
  <span class='label'>Members updated ({$memberCount})</span>
  <strong>Password:</strong> <code>{$memberPassword}</code>
</div>

<div class='item'>
  <span class='label'>Test Admin Login</span>
  Email: <code>admin@bodyfit.com</code><br>
  Password: <code>{$adminPassword}</code>
</div>

<div class='item'>
  <span class='label'>Test Member Login</span>
  Email: <code>juan@example.com</code><br>
  Password: <code>{$memberPassword}</code>
</div>

<div class='warn'>
  ⚠️ <strong>Delete this file now!</strong><br>
  Remove <code>reset_password.php</code> from your project folder after logging in.
</div>
</div></body></html>";