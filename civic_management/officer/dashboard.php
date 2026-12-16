<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('officer');
$stmt=$dbh->prepare("SELECT COUNT(*) total,SUM(status='Assigned') assigned,SUM(status='In Progress') progress,SUM(is_escalated=1) escalated FROM complaints WHERE officer_id=?"); $stmt->execute([current_user()['id']]); $s=$stmt->fetch();
$stmt=$dbh->prepare("SELECT * FROM complaints WHERE officer_id=? ORDER BY created_at DESC LIMIT 8"); $stmt->execute([current_user()['id']]); $rows=$stmt->fetchAll();
$assetPrefix='../'; $pageTitle='Officer Dashboard'; require '../includes/header.php';
?>
<h2 class="page-heading">Officer Dashboard</h2><p class="muted">Manage complaints assigned to your department.</p>
<div class="row g-3 mb-4"><?php foreach(['Total'=>'total','Assigned'=>'assigned','In Progress'=>'progress','Escalated'=>'escalated'] as $label=>$key): ?><div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-number"><?= (int)($s[$key]??0) ?></div><div class="stat-label"><?= e($label) ?></div></div></div><?php endforeach; ?></div>
<a class="btn btn-primary mb-3" href="assigned-complaints.php">View Assigned Complaints</a>
<div class="card"><div class="card-header">Recent assignments</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Complaint ID</th><th>Title</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['complaint_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['status']) ?></td><td><a href="update-complaint.php?id=<?= (int)$r['id'] ?>">Update</a></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require '../includes/footer.php'; ?>
