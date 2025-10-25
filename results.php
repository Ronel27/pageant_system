<?php
require_once 'db.php';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Results</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-4"><h2 class="mb-3">Final Results</h2>
<p><a href="index.php" class="btn btn-secondary btn-sm">Home</a></p>
<table class="table table-hover"><thead class="table-dark"><tr><th>Rank</th><th>Contestant</th><th>Total Score</th></tr></thead><tbody>
<?php
$res = $conn->query("SELECT r.rank, c.full_name, r.total_score FROM results r JOIN contestants c ON r.contestant_id = c.contestant_id ORDER BY r.rank ASC");
while ($row = $res->fetch_assoc()) {
    echo '<tr><td>'.htmlspecialchars($row['rank']).'</td><td>'.htmlspecialchars($row['full_name']).'</td><td>'.htmlspecialchars($row['total_score']).'</td></tr>';
}
?>
</tbody></table></div></body></html>
