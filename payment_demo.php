<?php
session_start();
include("db.php");
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$page_title = "Demo Payment • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm">
  <h3 class="mb-1">Demo UPI Payment</h3>
  <p class="text-muted mb-0">
    This is a <b>DEMO</b> screen for project presentation. <b>No real money</b> will be charged.
  </p>
</div>

<div class="row g-3 mt-2">
  <div class="col-12 col-md-6">
    <div class="card p-4 shadow-sm h-100">
      <h5 class="mb-2">Scan (Demo QR)</h5>
      <div class="border rounded p-3 bg-light text-center">
        <div style="font-size:12px" class="text-muted mb-2">NOT A REAL QR • DEMO ONLY</div>
        <div style="width:220px;height:220px;margin:auto;display:grid;place-items:center;border:2px dashed #999;border-radius:12px;">
          <div>
            <div style="font-size:48px;">⬛⬜</div>
            <div class="text-muted">Demo QR</div>
          </div>
        </div>
      </div>

      <div class="mt-3">
        <div class="d-flex justify-content-between">
          <span>Amount</span><b>₹199 (Demo)</b>
        </div>
        <div class="d-flex justify-content-between">
          <span>Plan</span><b>Premium</b>
        </div>
      </div>

      <div class="alert alert-warning mt-3 mb-0">
        For real payments, integrate Razorpay Test Mode (future scope).
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6">
    <div class="card p-4 shadow-sm h-100">
      <h5 class="mb-2">Payment Status</h5>

      <div class="border rounded p-3">
        <div class="d-flex justify-content-between">
          <span>Status</span>
          <span class="badge bg-secondary" id="statusBadge">Waiting</span>
        </div>
        <div class="mt-3">
          <div class="text-muted" style="font-size:14px;">Demo timer</div>
          <div class="progress" role="progressbar" aria-label="demo progress">
            <div class="progress-bar" id="progressBar" style="width: 0%"></div>
          </div>
        </div>
      </div>

      <div class="d-grid gap-2 mt-3">
        <a class="btn btn-success" href="upgrade.php?source=demo" onclick="setStatus('Success')">
          Simulate Success ✅
        </a>
        <button class="btn btn-outline-danger" type="button" onclick="setStatus('Failed')">
          Simulate Failure ❌
        </button>
        <a class="btn btn-outline-secondary" href="subscription.php">Back</a>
      </div>

      <div class="text-muted mt-3" style="font-size:12px;">
        Note: This screen is only for college demo. It does not connect to any UPI app.
      </div>
    </div>
  </div>
</div>

<script>
let p = 0;
const bar = document.getElementById('progressBar');
const badge = document.getElementById('statusBadge');

const timer = setInterval(() => {
  p += 5;
  if (p > 100) p = 100;
  bar.style.width = p + "%";
  if (p === 100) {
    badge.className = "badge bg-warning text-dark";
    badge.textContent = "Pending";
    clearInterval(timer);
  }
}, 200);

function setStatus(s){
  if(s === "Success"){
    badge.className = "badge bg-success";
    badge.textContent = "Success";
  } else {
    badge.className = "badge bg-danger";
    badge.textContent = "Failed";
    alert("Demo Payment Failed. Try again.");
  }
}
</script>

<?php include("partials/footer.php"); ?>