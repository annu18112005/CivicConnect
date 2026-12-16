<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('admin');
$open="'Pending','Assigned','In Progress','Reopened'";
$stmt=$dbh->query("SELECT * FROM complaints WHERE deadline < NOW() AND status IN ($open) AND is_escalated=0");
$late=$stmt->fetchAll();
foreach($late as $c){
 $dbh->prepare("UPDATE complaints SET is_escalated=1 WHERE id=?")->execute([$c['id']]);
 log_complaint_update($dbh,(int)$c['id'],(int)current_user()['id'],$c['status'],'Automatically flagged as overdue and escalated by deadline check.');
 create_notification($dbh,(int)$c['citizen_id'],(int)$c['id'],'Your complaint is overdue and has been escalated.');
}
$rows=$dbh->query("SELECT c.*,u.name citizen FROM complaints c JOIN users u ON u.id=c.citizen_id WHERE c.is_escalated=1 ORDER BY c.deadline ASC")->fetchAll();
$assetPrefix='../'; $pageTitle='Escalated Complaints'; require '../includes/header.php';
?>
<h2 class="page-heading">Deadline & Escalation Management</h2><p class="muted">Overdue open complaints are flagged when this page is checked.</p>
<div class="alert alert-info">Newly overdue complaints flagged during this visit: <?= count($late) ?>.</div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Complaint ID</th><th>Title</th><th>Citizen</th><th>Deadline</th><th>Status</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['complaint_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['citizen']) ?></td><td><?= e($r['deadline']) ?></td><td><?= e($r['status']) ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5" class="text-center py-4">No escalated complaints.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require '../includes/footer.php'; ?>
