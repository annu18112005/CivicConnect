<?php
require_once 'includes/config.php';
$pageTitle = 'Home';
require 'includes/header.php';
?>
<section class="hero mb-4">
  <span class="badge text-bg-light mb-3">Civic Issue Reporting & Accountability</span>
  <h1 class="display-5 fw-bold">A better way to report and resolve civic issues.</h1>
  <p class="lead mt-3">Report potholes, garbage, water leakage, broken streetlights and other public problems. Track progress and verify resolutions transparently.</p>
  <div class="d-flex flex-wrap gap-2 mt-4">
    <a href="signup.php" class="btn btn-light btn-lg">Report an Issue</a>
    <a href="login.php" class="btn btn-outline-light btn-lg">Track My Complaints</a>
  </div>
</section>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card h-100 p-3"><h5>Report</h5><p class="muted mb-0">Submit a complaint with its category, location and supporting photograph.</p></div></div>
  <div class="col-md-4"><div class="card h-100 p-3"><h5>Track</h5><p class="muted mb-0">Follow assignment, work progress and resolution updates using your complaint ID.</p></div></div>
  <div class="col-md-4"><div class="card h-100 p-3"><h5>Verify</h5><p class="muted mb-0">Confirm whether the reported issue has actually been resolved.</p></div></div>
</div>
<div class="card p-4">
  <h4>How it works</h4>
  <div class="row g-3 mt-1">
    <div class="col-md-3"><strong>1. Register</strong><p class="muted mb-0">Create your citizen account.</p></div>
    <div class="col-md-3"><strong>2. Report</strong><p class="muted mb-0">Submit the civic issue.</p></div>
    <div class="col-md-3"><strong>3. Follow up</strong><p class="muted mb-0">Track officer updates.</p></div>
    <div class="col-md-3"><strong>4. Verify</strong><p class="muted mb-0">Confirm or reopen the resolution.</p></div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
