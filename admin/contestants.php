<?php
require_once __DIR__ . '/../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $age = intval($_POST['age']);
    $remarks = trim($_POST['remarks']);
    $stmt = $conn->prepare("INSERT INTO contestants (full_name, age, remarks) VALUES (?, ?, ?)"); 
    $stmt->bind_param('sis', $name, $age, $remarks);
    $stmt->execute(); $stmt->close();
    $msg = 'Contestant added.';
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contestants WHERE contestant_id = ?"); $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close();
    $msg = 'Contestant deleted.';
}

$res = $conn->query("SELECT * FROM contestants ORDER BY created_at ASC");
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Manage Contestants</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light">
<div class="container py-4">
  <h3>Manage Contestants</h3>
  <?php if (!empty($msg)): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
  <div class="card mb-3"><div class="card-body">
  <form method="post" class="row g-2">
    <input type="hidden" name="add" value="1">
    <div class="col-md-6"><input name="name" class="form-control" placeholder="Full name" required></div>
    <div class="col-md-2"><input name="age" type="number" class="form-control" placeholder="Age"></div>
    <div class="col-md-4"><input name="remarks" class="form-control" placeholder="Remarks"></div>
    <div class="col-12 mt-2"><button class="btn btn-primary">Add Contestant</button></div>
  </form>
  </div></div>

  <table class="table table-striped">
    <thead><tr><th>#</th><th>Name</th><th>Age</th><th>Remarks</th><th>Action</th></tr></thead><tbody>
    <?php while ($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($r['contestant_id'])?></td>
        <td><?=htmlspecialchars($r['full_name'])?></td>
        <td><?=htmlspecialchars($r['age'])?></td>
        <td><?=htmlspecialchars($r['remarks'])?></td>
        <td><a class="btn btn-sm btn-danger" href="contestants.php?delete=<?=$r['contestant_id']?>" onclick="return confirm('Delete?')">Delete</a></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body></html>
