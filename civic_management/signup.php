<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
if (current_user()) redirect(current_user()['role'] . '/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || !preg_match('/^[0-9+\-\s]{10,15}$/', $mobile) || strlen($password) < 8) {
        $error = 'Enter a name, a valid mobile number and a password of at least 8 characters.';
    } else {
        try {
            $stmt = $dbh->prepare("INSERT INTO users(name,mobile,email,password,role) VALUES(?,?,?,?, 'citizen')");
            $stmt->execute([$name,$mobile,$email !== '' ? $email : null,password_hash($password,PASSWORD_DEFAULT)]);
            set_flash('Registration successful. Please log in.');
            redirect('login.php');
        } catch (PDOException $e) {
            $error = 'This mobile number or email may already be registered.';
        }
    }
}
$pageTitle='Sign Up';
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card p-4">
<h2 class="page-heading">Create citizen account</h2><p class="muted">Register to report and track civic issues.</p>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" required maxlength="100" value="<?= e($_POST['name'] ?? '') ?>"></div>
  <div class="mb-3"><label class="form-label">Mobile number</label><input class="form-control" name="mobile" required maxlength="15" value="<?= e($_POST['mobile'] ?? '') ?>"></div>
  <div class="mb-3"><label class="form-label">Email (optional)</label><input type="email" class="form-control" name="email" value="<?= e($_POST['email'] ?? '') ?>"></div>
  <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required minlength="8"></div>
  <button class="btn btn-primary w-100">Create Account</button>
</form>
<p class="mt-3 mb-0 text-center">Already registered? <a href="login.php">Login</a></p>
</div></div></div>
<?php require 'includes/footer.php'; ?>
