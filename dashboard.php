<?php
session_start();

if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    if ($username === 'admin') {
        $_SESSION['username'] = 'admin';
        header('Location: dashboard.php');
        exit;
    }
    echo "<script>alert('Username tidak ditemukan');window.location='index.php';</script>";
    exit;
}

if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  </head>
  <body class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 m-0">Dashboard</h1>
      <a href="session.php" class="btn btn-outline-danger">Logout</a>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Selamat datang, admin!</h5>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  </body>
</html>