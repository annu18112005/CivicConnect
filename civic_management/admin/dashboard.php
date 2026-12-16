<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('admin');
$stats=$dbh->query("SELECT COUNT(*) total, SUM(status='Pending') pending, SUM(status='Resolved') resolved, SUM(is_escalated=1) escalated FROM complaints")->fetch();
$recent=$dbh->query("SELECT c.*,u.name citizen FROM complaints c JOIN users u ON u.id=c.citizen_id ORDER BY c.created_at DESC LIMIT 8")->fetchAll();
$assetPrefix='../'; $pageTitle='Admin Dashboard'; require '../includes/header.php';
?>
<h2 class="page-heading">Administrator Dashboard</h2><p class="muted">Monitor complaints, departments and service performance.</p>
<div class="row g-3 mb-4"><?php foreach(['Total'=>'total','Pending'=>'pending','Resolved'=>'resolved','Escalated'=>'escalated'] as $label=>$key): ?><div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-number"><?= (int)($stats[$key]??0) ?></div><div class="stat-label"><?= e($label) ?> complaints</div></div></div><?php endforeach; ?></div>
<div class="d-flex flex-wrap gap-2 mb-3"><a class="btn btn-primary" href="manage-complaints.php">Manage Complaints</a><a class="btn btn-outline-secondary" href="manage-users.php">Manage Users</a><a class="btn btn-outline-secondary" href="escalated-complaints.php">Escalations</a><a class="btn btn-outline-secondary" href="reports.php">Reports</a></div>
<div class="card"><div class="card-header">Latest complaints</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>ID</th><th>Title</th><th>Citizen</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($recent as $r): ?><tr><td><?= e($r['complaint_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['citizen']) ?></td><td><?= e($r['status']) ?></td><td><a href="manage-complaints.php">Manage</a></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require '../includes/footer.php'; ?>
