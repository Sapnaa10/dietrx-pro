<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// User data (plan_type may or may not exist; using NULL-safe)
$user_result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $user_result->fetch_assoc();

// BMI history table
$bmi_result = $conn->query("SELECT * FROM bmi_records 
                            WHERE user_id='$user_id' 
                            ORDER BY created_at DESC");

// Chart data (last 10 entries)
$chart_result = $conn->query("SELECT bmi, created_at 
                              FROM bmi_records 
                              WHERE user_id='$user_id' 
                              ORDER BY created_at DESC 
                              LIMIT 10");

$chart_labels = [];
$chart_bmi = [];
while($c = $chart_result->fetch_assoc()){
    $chart_labels[] = substr($c['created_at'], 0, 10);
    $chart_bmi[] = (float)$c['bmi'];
}
$chart_labels = array_reverse($chart_labels);
$chart_bmi = array_reverse($chart_bmi);

// Trial days left
$today = new DateTime(date("Y-m-d"));
$trialEnd = new DateTime($user['trial_end']);
$daysLeft = (int)$today->diff($trialEnd)->format("%r%a"); // negative if expired

// Monthly usage (only meaningful after trial for free users)
$month = date("m");
$year = date("Y");
$usageRow = $conn->query("SELECT plans_generated FROM usage_tracking 
                          WHERE user_id='$user_id' AND month='$month' AND year='$year'")->fetch_assoc();
$used = $usageRow ? (int)$usageRow['plans_generated'] : 0;

$page_title = "Dashboard • DietRx Pro";
include("partials/header.php");
?>

<style>
@media (max-width: 576px) {
  .card { padding: 1rem !important; }
  h3 { font-size: 1.25rem; }
  h4 { font-size: 1.1rem; }
}
.badge { font-size: 0.85rem; }
</style>

<!-- Top Summary Card -->
<div class="card p-4 shadow-sm">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h3 class="mb-1">Welcome <?php echo htmlspecialchars($user['name']); ?> 👋</h3>
      <div class="text-muted"><?php echo htmlspecialchars($user['email']); ?></div>
    </div>

    <div class="text-end">
      <div class="fw-semibold">
        Plan:
        <span class="badge bg-dark">
          <?php echo strtoupper(htmlspecialchars($user['plan_type'] ?? 'free')); ?>
        </span>
      </div>
    </div>
  </div>

  <hr>

  <div class="row g-2">
    <div class="col-12 col-md-6">
      <div class="border rounded p-2 bg-light">
        <strong>Trial Ends On:</strong> <?php echo htmlspecialchars($user['trial_end']); ?>
        <?php if($daysLeft >= 0): ?>
          <span class="badge bg-success ms-2"><?php echo $daysLeft; ?> days left</span>
        <?php else: ?>
          <span class="badge bg-danger ms-2">Trial Expired</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-12 col-md-6">
      <div class="border rounded p-2 bg-light">
        <strong>Monthly Free Usage:</strong>
        <?php
          $isPremium = (($user['plan_type'] ?? 'free') === 'premium');
          if($isPremium){
            echo "<span class='badge bg-success'>Unlimited</span>";
          } else {
            if($daysLeft >= 0){
              echo "<span class='badge bg-primary'>Unlimited (Trial)</span>";
            } else {
              echo "<span class='badge bg-warning text-dark'>{$used}/2 used</span>";
            }
          }
        ?>
      </div>
    </div>
  </div>

  <!-- Mobile-friendly buttons -->
  <div class="d-flex flex-wrap gap-2 justify-content-center mt-3">
    <a href="bmi.php" class="btn btn-success">Calculate BMI</a>
    <a href="disease_selection.php" class="btn btn-primary">Diet Plan</a>
    <a href="history.php" class="btn btn-outline-primary">History</a>
    <a href="subscription.php" class="btn btn-outline-success">Subscription</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>
</div>

<!-- BMI Chart -->
<div class="card p-3 shadow-sm mt-4">
  <h4 class="mb-3">BMI Progress Chart</h4>
  <div class="position-relative" style="height:220px;">
    <canvas id="bmiChart"></canvas>
  </div>
  <?php if(count($chart_labels) == 0): ?>
    <div class="text-muted mt-2">No BMI records yet. Calculate BMI to see the chart.</div>
  <?php endif; ?>
</div>

<!-- BMI Table -->
<div class="card p-3 shadow-sm mt-4">
  <h4>Your BMI History</h4>

  <div class="table-responsive mt-2">
    <table class="table table-bordered align-middle mb-0">
      <thead>
        <tr>
          <th>Date</th>
          <th>Weight (kg)</th>
          <th>Height</th>
          <th>BMI</th>
          <th>Category</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $bmi_result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td><?php echo htmlspecialchars($row['weight']); ?></td>
            <td><?php echo htmlspecialchars($row['feet']); ?> ft <?php echo htmlspecialchars($row['inches']); ?> in</td>
            <td><?php echo htmlspecialchars($row['bmi']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const labels = <?php echo json_encode($chart_labels); ?>;
const bmiData = <?php echo json_encode($chart_bmi); ?>;

if (labels.length > 0) {
  new Chart(document.getElementById('bmiChart'), {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: 'BMI',
        data: bmiData,
        tension: 0.3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: true }
      },
      scales: {
        y: { beginAtZero: false }
      }
    }
  });
}
</script>

<?php include("partials/footer.php"); ?>