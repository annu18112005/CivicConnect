<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('officer');
$id=(int)($_GET['id']??$_POST['complaint_id']??0);
$stmt=$dbh->prepare("SELECT * FROM complaints WHERE id=? AND officer_id=?"); $stmt->execute([$id,current_user()['id']]); $c=$stmt->fetch();
if(!$c){http_response_code(404);exit('Assigned complaint not found.');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
  $status=$_POST['status']??''; $remarks=trim($_POST['remarks']??'');
  $allowed=['In Progress','Pending Verification'];
  if(!in_array($status,$allowed,true)) throw new RuntimeException('Invalid status selected.');
  if($status==='Pending Verification' && $remarks==='') throw new RuntimeException('Add resolution remarks before submitting for verification.');
  $resolutionImage=upload_image('resolution_image','resolutions');
  $sql="UPDATE complaints SET status=?,resolution_image=COALESCE(?,resolution_image) WHERE id=? AND officer_id=?";
  $dbh->prepare($sql)->execute([$status,$resolutionImage,$id,current_user()['id']]);
  log_complaint_update($dbh,$id,(int)current_user()['id'],$status,$remarks);
  $stmt=$dbh->prepare("SELECT citizen_id,complaint_code FROM complaints WHERE id=?"); $stmt->execute([$id]); $info=$stmt->fetch();
  create_notification($dbh,(int)$info['citizen_id'],$id,"Complaint {$info['complaint_code']} status updated to {$status}.");
  set_flash('Complaint updated successfully.');
  redirect('assigned-complaints.php');
 }catch(Throwable $e){$error=$e->getMessage();}
}
$assetPrefix='../'; $pageTitle='Update Complaint'; require '../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-7"><div class="card p-4">
<h2 class="page-heading">Update <?= e($c['complaint_code']) ?></h2><p><?= e($c['title']) ?></p>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="complaint_id" value="<?= (int)$id ?>">
<div class="mb-3"><label class="form-label">New status</label><select name="status" class="form-select" required><option value="In Progress">In Progress</option><option value="Pending Verification">Submit for Citizen Verification</option></select></div>
<div class="mb-3"><label class="form-label">Work remarks</label><textarea name="remarks" class="form-control" rows="4" required></textarea></div>
<div class="mb-3"><label class="form-label">Resolution photograph (optional)</label><input type="file" name="resolution_image" class="form-control" accept="image/jpeg,image/png,image/webp"></div>
<button class="btn btn-primary">Save Update</button> <a href="assigned-complaints.php" class="btn btn-outline-secondary">Cancel</a>
</form></div></div></div>
<?php require '../includes/footer.php'; ?>
