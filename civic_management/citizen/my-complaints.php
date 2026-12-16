<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('citizen');
$stmt=$dbh->prepare("SELECT c.*,cat.category_name FROM complaints c JOIN categories cat ON cat.id=c.category_id WHERE c.citizen_id=? ORDER BY c.created_at DESC");
$stmt->execute([current_user()['id']]); $rows=$stmt->fetchAll();
$assetPrefix='../'; $pageTitle='My Complaints'; require '../includes/header.php';
?>
<h2 class="page-heading">My Complaints</h2><p class="muted">All complaints submitted from your account.</p>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Complaint ID</th><th>Title</th><th>Category</th><th>Status</th><th>Deadline</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['complaint_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['category_name']) ?></td><td><?= e($r['status']) ?><?= $r['is_escalated']?' (Escalated)':'' ?></td><td><?= e($r['deadline']) ?></td><td><a href="track-complaint.php?id=<?= (int)$r['id'] ?>">Details</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="text-center py-4 muted">No complaints found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require '../includes/footer.php'; ?>
