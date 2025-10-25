<?php
require_once __DIR__ . '/../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Pageant Admin</a>
    <div class="d-flex">
      <a href="../index.php" class="btn btn-outline-light btn-sm me-2">Home</a>
      <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <h3>Welcome, <?=htmlspecialchars($_SESSION['admin_user'])?></h3>
  <div class="row mt-3">
    <div class="col-md-4"><a href="judges.php" class="btn btn-outline-primary w-100 mb-2">Manage Judges</a></div>
    <div class="col-md-4"><a href="contestants.php" class="btn btn-outline-primary w-100 mb-2">Manage Contestants</a></div>
    <div class="col-md-4"><a href="criteria.php" class="btn btn-outline-primary w-100 mb-2">Manage Criteria</a></div>
  </div>
  <div class="row mt-2">
    <div class="col-md-4"><a href="../judge/login.php" class="btn btn-success w-100 mb-2">Judge Login Page</a></div>
    <div class="col-md-4"><a href="../compute_results.php" class="btn btn-warning w-100 mb-2">Compute Results</a></div>
    <div class="col-md-4"><a href="../results.php" class="btn btn-info w-100 mb-2">View Results</a></div>
  </div>
</div>
</body>
</html>
