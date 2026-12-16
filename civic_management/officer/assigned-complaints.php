<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('officer');
$stmt=$dbh->prepare("SELECT * FROM complaints WHERE officer_id=? ORDER BY deadline ASC"); $stmt->execute([current_user()['id']]); $rows=$stmt->fetchAll();
$assetPrefix='../'; $pageTitle='Assigned Complaints'; require '../includes/header.php';
?>
<h2 class="page-heading">Assigned Complaints</h2><div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Complaint ID</th><th>Title</th><th>Area</th><th>Deadline</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['complaint_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['area']) ?></td><td><?= e($r['deadline']) ?></td><td><?= e($r['status']) ?><?= $r['is_escalated']?' · Escalated':'' ?></td><td><a href="update-complaint.php?id=<?= (int)$r['id'] ?>">Update</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="text-center py-4">No complaints assigned.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require '../includes/footer.php'; ?>
