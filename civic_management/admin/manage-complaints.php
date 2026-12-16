<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('admin');
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['assign'])){
 $cid=(int)$_POST['complaint_id']; $officer=(int)$_POST['officer_id'];
 $stmt=$dbh->prepare("SELECT department_id FROM complaints WHERE id=?"); $stmt->execute([$cid]); $dept=$stmt->fetchColumn();
 $stmt=$dbh->prepare("SELECT id FROM users WHERE id=? AND role='officer' AND department_id=?"); $stmt->execute([$officer,$dept]);
 if($stmt->fetch()){
  $dbh->prepare("UPDATE complaints SET officer_id=?,status='Assigned' WHERE id=?")->execute([$officer,$cid]);
  log_complaint_update($dbh,$cid,(int)current_user()['id'],'Assigned','Complaint assigned to an officer by administrator.');
  create_notification($dbh,$officer,$cid,"A new complaint has been assigned to you.");
  set_flash('Officer assigned successfully.');
 }else set_flash('Select an officer from the complaint department.','danger');
 redirect('manage-complaints.php');
}
$rows=$dbh->query("SELECT c.*,u.name citizen,d.department_name FROM complaints c JOIN users u ON u.id=c.citizen_id JOIN departments d ON d.id=c.department_id ORDER BY c.created_at DESC")->fetchAll();
$officers=$dbh->query("SELECT id,name,department_id FROM users WHERE role='officer' ORDER BY name")->fetchAll();
$assetPrefix='../'; $pageTitle='Manage Complaints'; require '../includes/header.php';
?>
<h2 class="page-heading">Manage Complaints</h2><p class="muted">Review citizen reports and assign them to department officers.</p>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Complaint</th><th>Citizen</th><th>Department</th><th>Status</th><th>Assign officer</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><strong><?= e($r['complaint_code']) ?></strong><br><?= e($r['title']) ?><div class="small muted"><?= e($r['area']) ?></div></td><td><?= e($r['citizen']) ?></td><td><?= e($r['department_name']) ?></td><td><?= e($r['status']) ?><?= $r['is_escalated']?' · Escalated':'' ?></td><td><form method="post" class="d-flex gap-2"><input type="hidden" name="complaint_id" value="<?= (int)$r['id'] ?>"><select name="officer_id" class="form-select form-select-sm" required><option value="">Choose</option><?php foreach($officers as $o): if((int)$o['department_id']===(int)$r['department_id']): ?><option value="<?= (int)$o['id'] ?>" <?= (int)$r['officer_id']===(int)$o['id']?'selected':'' ?>><?= e($o['name']) ?></option><?php endif; endforeach; ?></select><button name="assign" class="btn btn-sm btn-primary">Assign</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="5" class="text-center py-4">No complaints submitted.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require '../includes/footer.php'; ?>
