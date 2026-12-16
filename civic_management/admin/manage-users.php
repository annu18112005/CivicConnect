<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['user_id']??0); $role=$_POST['role']??'citizen'; $dept=($_POST['department_id']??'')!==''?(int)$_POST['department_id']:null;
 if(in_array($role,['citizen','admin','officer'],true)){
  $stmt=$dbh->prepare("UPDATE users SET role=?,department_id=? WHERE id=?"); $stmt->execute([$role,$role==='officer'?$dept:null,$id]);
  set_flash('User role updated.');
 }
 redirect('manage-users.php');
}
$users=$dbh->query("SELECT u.*,d.department_name FROM users u LEFT JOIN departments d ON d.id=u.department_id ORDER BY u.created_at DESC")->fetchAll();
$deps=$dbh->query("SELECT * FROM departments")->fetchAll();
$assetPrefix='../'; $pageTitle='Manage Users'; require '../includes/header.php';
?>
<h2 class="page-heading">Manage Users</h2><p class="muted">Promote registered accounts to officer or administrator roles.</p>
<div class="alert alert-warning">For this educational build, public registration creates citizen accounts only. Assign trusted users their correct roles here.</div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Name</th><th>Mobile</th><th>Current role</th><th>Change role</th></tr></thead><tbody>
<?php foreach($users as $u): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['mobile']) ?></td><td><?= e($u['role']) ?></td><td><form method="post" class="d-flex gap-2 flex-wrap"><input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>"><select name="role" class="form-select form-select-sm" style="max-width:130px"><option value="citizen" <?= $u['role']==='citizen'?'selected':'' ?>>Citizen</option><option value="officer" <?= $u['role']==='officer'?'selected':'' ?>>Officer</option><option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>Admin</option></select><select name="department_id" class="form-select form-select-sm" style="max-width:180px"><option value="">Department (officers)</option><?php foreach($deps as $d): ?><option value="<?= (int)$d['id'] ?>" <?= (int)$u['department_id']===(int)$d['id']?'selected':'' ?>><?= e($d['department_name']) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-primary">Save</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require '../includes/footer.php'; ?>
