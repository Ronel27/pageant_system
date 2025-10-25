<?php
require_once __DIR__ . '/../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $percentage = floatval($_POST['percentage']);
    $stmt = $conn->prepare("INSERT INTO criteria (criteria_name, percentage) VALUES (?, ?)"); 
    $stmt->bind_param('sd', $name, $percentage);
    $stmt->execute(); $stmt->close();
    $msg = 'Criteria added.';
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM criteria WHERE criteria_id = ?"); $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close();
    $msg = 'Criteria deleted.';
}

$res = $conn->query("SELECT * FROM criteria ORDER BY created_at ASC");
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Manage Criteria</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light">
<div class="container py-4">
  <h3>Manage Criteria</h3>
  <?php if (!empty($msg)): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
  <div class="card mb-3"><div class="card-body">
  <form method="post" class="row g-2">
    <input type="hidden" name="add" value="1">
    <div class="col-md-6"><input name="name" class="form-control" placeholder="Criteria name" required></div>
    <div class="col-md-4"><input name="percentage" type="number" step="0.01" max="100" min="0" class="form-control" placeholder="Percentage" required></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
  </form>
  </div></div>

  <table class="table table-striped">
    <thead><tr><th>#</th><th>Criteria</th><th>%</th><th>Action</th></tr></thead><tbody>
    <?php while ($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($r['criteria_id'])?></td>
        <td><?=htmlspecialchars($r['criteria_name'])?></td>
        <td><?=htmlspecialchars($r['percentage'])?></td>
        <td><a class="btn btn-sm btn-danger" href="criteria.php?delete=<?=$r['criteria_id']?>" onclick="return confirm('Delete?')">Delete</a></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body></html>
