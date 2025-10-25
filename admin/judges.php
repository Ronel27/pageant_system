<?php
require_once __DIR__ . '/../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO judges (full_name, username, password) VALUES (?, ?, ?)"); 
    $stmt->bind_param('sss', $name, $username, $password);
    $stmt->execute(); $stmt->close();
    $msg = 'Judge added.';
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM judges WHERE judge_id = ?"); $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close();
    $msg = 'Judge deleted.';
}

$res = $conn->query("SELECT judge_id, full_name, username, created_at FROM judges ORDER BY created_at DESC");
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Manage Judges</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light">
<div class="container py-4">
  <h3>Manage Judges</h3>
  <?php if (!empty($msg)): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
  <div class="card mb-3"><div class="card-body">
  <form method="post" class="row g-2">
    <input type="hidden" name="add" value="1">
    <div class="col-md-4"><input name="name" class="form-control" placeholder="Full name" required></div>
    <div class="col-md-3"><input name="username" class="form-control" placeholder="username" required></div>
    <div class="col-md-3"><input name="password" class="form-control" placeholder="password" required></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
  </form>
  </div></div>

  <table class="table table-striped">
    <thead><tr><th>#</th><th>Name</th><th>Username</th><th>Added</th><th>Action</th></tr></thead><tbody>
    <?php while ($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($r['judge_id'])?></td>
        <td><?=htmlspecialchars($r['full_name'])?></td>
        <td><?=htmlspecialchars($r['username'])?></td>
        <td><?=htmlspecialchars($r['created_at'])?></td>
        <td><a class="btn btn-sm btn-danger" href="judges.php?delete=<?=$r['judge_id']?>" onclick="return confirm('Delete?')">Delete</a></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body></html>
