<?php
declare(strict_types=1);
require_once __DIR__ . '/../auth.php';
$__currentUser = current_user();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RecRes PHP App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4@5/bootstrap-4.min.css" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
      <div class="container">
        <a class="navbar-brand" href="index.php">RecRes</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarsExample">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="all_users.php">All Users</a></li>
          </ul>
          <div class="d-flex">
<?php if ($__currentUser): ?>
            <button id="logoutBtn" class="btn btn-outline-warning btn-sm">Logout</button>
<?php else: ?>
            <a href="login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
            <a href="register.php" class="btn btn-warning btn-sm">Register</a>
<?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
      const logoutBtn = document.getElementById('logoutBtn');
      if (!logoutBtn) return;
      logoutBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        try {
          const fd = new FormData();
          fd.append('action', 'logout');
          await fetch('api.php', { method: 'POST', body: fd });
        } catch (_) {
          // ignore; we'll still redirect
        } finally {
          window.location.href = 'index.php';
        }
      });
    });
    </script>
    <div class="container">
