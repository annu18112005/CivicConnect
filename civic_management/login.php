<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
if (current_user()) redirect(current_user()['role'] . '/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $mobile=trim($_POST['mobile'] ?? '');
    $password=$_POST['password'] ?? '';
    $stmt=$dbh->prepare("SELECT id,name,mobile,email,password,role,department_id FROM users WHERE mobile=?");
    $stmt->execute([$mobile]);
    $user=$stmt->fetch();
    if($user && password_verify($password,$user['password'])){
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user']=$user;
        redirect($user['role'].'/dashboard.php');
    } else $error='Invalid mobile number or password.';
}
$pageTitle='Login'; require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-4">
<h2 class="page-heading">Welcome back</h2><p class="muted">Log in to CivicConnect.</p>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<div class="mb-3"><label class="form-label">Mobile number</label><input class="form-control" name="mobile" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
<button class="btn btn-primary w-100">Login</button>
</form><p class="mt-3 mb-0 text-center">New citizen? <a href="signup.php">Create account</a></p>
</div></div></div>
<?php require 'includes/footer.php'; ?>
