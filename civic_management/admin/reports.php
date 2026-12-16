<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('admin');
$byStatus=$dbh->query("SELECT status,COUNT(*) total FROM complaints GROUP BY status ORDER BY total DESC")->fetchAll();
$byDept=$dbh->query("SELECT d.department_name,COUNT(c.id) total,SUM(c.status='Resolved') resolved,SUM(c.is_escalated=1) escalated FROM departments d LEFT JOIN complaints c ON c.department_id=d.id GROUP BY d.id ORDER BY total DESC")->fetchAll();
$repeat=$dbh->query("SELECT area,category_id,COUNT(*) total FROM complaints GROUP BY area,category_id HAVING COUNT(*)>1 ORDER BY total DESC LIMIT 10")->fetchAll();
$assetPrefix='../'; $pageTitle='Reports & Analytics'; require '../includes/header.php';
?>
<h2 class="page-heading">Reports & Analytics</h2><p class="muted">A summary of complaint volume, department performance and recurring issues.</p>
<div class="row g-3"><div class="col-lg-6"><div class="card p-3 h-100"><h5>Status summary</h5><table class="table"><thead><tr><th>Status</th><th>Count</th></tr></thead><tbody><?php foreach($byStatus as $r): ?><tr><td><?= e($r['status']) ?></td><td><?= (int)$r['total'] ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<div class="col-lg-6"><div class="card p-3 h-100"><h5>Department performance</h5><div class="table-responsive"><table class="table"><thead><tr><th>Department</th><th>Total</th><th>Resolved</th><th>Escalated</th></tr></thead><tbody><?php foreach($byDept as $r): ?><tr><td><?= e($r['department_name']) ?></td><td><?= (int)$r['total'] ?></td><td><?= (int)$r['resolved'] ?></td><td><?= (int)$r['escalated'] ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<div class="col-12"><div class="card p-3"><h5>Repeated issues by area and category</h5><table class="table"><thead><tr><th>Area</th><th>Category ID</th><th>Reports</th></tr></thead><tbody><?php foreach($repeat as $r): ?><tr><td><?= e($r['area']) ?></td><td><?= (int)$r['category_id'] ?></td><td><?= (int)$r['total'] ?></td></tr><?php endforeach; ?></tbody></table><p class="small muted mb-0">Repeated issues are grouped by the same area and category.</p></div></div></div>
<?php require '../includes/footer.php'; ?>
