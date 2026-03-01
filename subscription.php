<?php
session_start();
include("db.php");
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];
$u = $conn->query("SELECT plan_type, trial_end FROM users WHERE id='$user_id'")->fetch_assoc();

$page_title="Subscription • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm">
  <h3 class="mb-2">Subscription Plans</h3>
  <p class="mb-1">Current Plan: <b><?php echo strtoupper($u['plan_type']); ?></b></p>
  <p class="text-muted mb-0">Trial Ends: <b><?php echo $u['trial_end']; ?></b></p>
</div>

<div class="row g-3 mt-2">
  <div class="col-12 col-md-6">
    <div class="card p-4 shadow-sm h-100">
      <h4>Free</h4>
      <ul class="mt-3">
        <li>15 days free trial</li>
        <li>After trial: 2 diet plans/month</li>
        <li>BMI + basic diet output</li>
      </ul>
      <button class="btn btn-outline-secondary w-100" disabled>Default Plan</button>
    </div>
  </div>

  <div class="col-12 col-md-6">
    <div class="card p-4 shadow-sm h-100 border-success">
      <h4>Premium</h4>
      <ul class="mt-3">
        <li>Unlimited diet plans</li>
        <li>Unlimited regenerate</li>
        <li>Diet History access</li>
        <li>Progress tracking (optional)</li>
      </ul>

      <?php if($u['plan_type'] == 'premium'): ?>
        <button class="btn btn-success w-100" disabled>Premium Active ✅</button>
      <?php else: ?>
        <a href="payment_demo.php" class="btn btn-success w-100">Pay & Upgrade (Demo)</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include("partials/footer.php"); ?>