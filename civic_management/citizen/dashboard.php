<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('citizen');
$uid=(int)current_user()['id'];
$stmt=$dbh->prepare("SELECT COUNT(*) total, SUM(status='Pending') pending, SUM(status='Resolved') resolved, SUM(is_escalated=1) escalated FROM complaints WHERE citizen_id=?");
$stmt->execute([$uid]); $stats=$stmt->fetch();
$stmt=$dbh->prepare("SELECT * FROM complaints WHERE citizen_id=? ORDER BY created_at DESC LIMIT 5"); $stmt->execute([$uid]); $rows=$stmt->fetchAll();
$assetPrefix='../'; $pageTitle='Citizen Dashboard'; require '../includes/header.php';
?>
<h2 class="page-heading">Citizen Dashboard</h2><p class="muted">Report public issues and follow their progress.</p>
<div class="row g-3 mb-4">
<?php foreach(['Total Complaints'=>'total','Pending'=>'pending','Resolved'=>'resolved','Escalated'=>'escalated'] as $label=>$key): ?>
<div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-number"><?= (int)($stats[$key] ?? 0) ?></div><div class="stat-label"><?= e($label) ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="d-flex flex-wrap gap-2 mb-3"><a class="btn btn-primary" href="submit-complaint.php">+ Submit Complaint</a><a class="btn btn-outline-secondary" href="my-complaints.php">View All Complaints</a></div>
<div class="card"><div class="card-header">Recent complaints</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Complaint ID</th><th>Title</th><th>Status</th><th>Created</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['complaint_code']) ?></td><td><?= e($r['title']) ?></td><td><span class="badge-status"><?= e($r['status']) ?><?= $r['is_escalated']?' · Escalated':'' ?></span></td><td><?= e($r['created_at']) ?></td><td><a href="track-complaint.php?id=<?= (int)$r['id'] ?>">Track</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5" class="text-center muted py-4">No complaints submitted yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require '../includes/footer.php'; ?>
