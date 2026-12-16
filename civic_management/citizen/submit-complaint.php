<?php
require_once '../includes/config.php'; require_once '../includes/functions.php'; require_role('citizen');
$error='';
$cats=$dbh->query("SELECT c.id,c.category_name,c.department_id,c.default_deadline_hours,d.department_name FROM categories c JOIN departments d ON d.id=c.department_id ORDER BY c.category_name")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
  $title=trim($_POST['title']??''); $desc=trim($_POST['description']??''); $location=trim($_POST['location']??''); $area=trim($_POST['area']??''); $catId=(int)($_POST['category_id']??0);
  $stmt=$dbh->prepare("SELECT * FROM categories WHERE id=?"); $stmt->execute([$catId]); $cat=$stmt->fetch();
  if(!$cat || !$title || !$desc || !$location || !$area) throw new RuntimeException('Please complete all required fields.');
  $image=upload_image('image','complaints');
  $code='CIV'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
  $deadline=date('Y-m-d H:i:s',time()+((int)$cat['default_deadline_hours']*3600));
  $stmt=$dbh->prepare("INSERT INTO complaints(complaint_code,citizen_id,category_id,department_id,title,description,location,area,image,deadline) VALUES(?,?,?,?,?,?,?,?,?,?)");
  $stmt->execute([$code,current_user()['id'],$catId,$cat['department_id'],$title,$desc,$location,$area,$image,$deadline]);
  $id=(int)$dbh->lastInsertId(); log_complaint_update($dbh,$id,(int)current_user()['id'],'Pending','Complaint submitted by citizen.');
  create_notification($dbh,(int)current_user()['id'],$id,"Your complaint {$code} has been submitted.");
  set_flash("Complaint submitted successfully. Your ID is {$code}.");
  redirect('my-complaints.php');
 }catch(Throwable $e){$error=$e->getMessage();}
}
$assetPrefix='../'; $pageTitle='Submit Complaint'; require '../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8"><div class="card p-4">
<h2 class="page-heading">Report a civic issue</h2><p class="muted">Provide accurate details so the appropriate department can respond.</p>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<div class="mb-3"><label class="form-label">Complaint title</label><input name="title" class="form-control" maxlength="200" required></div>
<div class="mb-3"><label class="form-label">Category</label><select name="category_id" class="form-select" required><option value="">Select category</option><?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['category_name'].' — '.$c['department_name']) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4" required></textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Area / locality</label><input name="area" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Specific location / landmark</label><input name="location" class="form-control" required></div></div>
<div class="mb-3"><label class="form-label">Photograph (optional, max 3 MB)</label><input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp"></div>
<button class="btn btn-primary">Submit Complaint</button> <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
</form></div></div></div>
<?php require '../includes/footer.php'; ?>
