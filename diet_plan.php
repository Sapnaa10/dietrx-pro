<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$disease = $_POST['disease'] ?? '';

if($disease == '') {
    header("Location: disease_selection.php");
    exit;
}

// Get trial + plan info
$user_data = $conn->query("SELECT trial_end, plan_type FROM users WHERE id='$user_id'");
$user_info = $user_data->fetch_assoc();

$today = date("Y-m-d");
$isPremium = (($user_info['plan_type'] ?? 'free') === 'premium');

// 🔒 Trial expired + not premium → check monthly limit
if($today > $user_info['trial_end'] && !$isPremium) {

    $month = date("m");
    $year = date("Y");

    $check_usage = $conn->query("SELECT * FROM usage_tracking 
                                 WHERE user_id='$user_id' 
                                 AND month='$month' 
                                 AND year='$year'");

    if($check_usage->num_rows > 0) {
        $usage = $check_usage->fetch_assoc();

        if($usage['plans_generated'] >= 2) {
            echo "<script>alert('Free limit reached! Please upgrade to Premium.'); window.location='subscription.php';</script>";
            exit;
        }
    }
}

// Get latest BMI record
$last = $conn->query("SELECT * FROM bmi_records 
                      WHERE user_id='$user_id' 
                      ORDER BY created_at DESC 
                      LIMIT 1");

$last_bmi = $last->fetch_assoc();

if(!$last_bmi){
    echo "<script>alert('Please calculate BMI first!'); window.location='bmi.php';</script>";
    exit;
}

$weight = $last_bmi['weight'];
$feet = $last_bmi['feet'];
$inches = $last_bmi['inches'];

// 🧠 Call Python AI
$cmd = "py ai/diet_engine.py $weight $feet $inches \"$disease\"";
$output = shell_exec($cmd);

$data = json_decode($output, true);

if(!$data){
    die("AI Engine Error: " . htmlspecialchars($output));
}

// Save diet plan
$bmi = $data['bmi'];
$calories = $data['calories'];

$breakfast = $conn->real_escape_string($data['breakfast']);
$lunch = $conn->real_escape_string($data['lunch']);
$dinner = $conn->real_escape_string($data['dinner']);
$snacks = $conn->real_escape_string($data['snacks']);
$avoid = $conn->real_escape_string($data['avoid']);
$disease_safe = $conn->real_escape_string($disease);

$conn->query("INSERT INTO diet_plans 
              (user_id, disease, bmi, calories, breakfast, lunch, dinner, snacks, avoid)
              VALUES 
              ('$user_id', '$disease_safe', '$bmi', '$calories', 
               '$breakfast', '$lunch', '$dinner', '$snacks', '$avoid')");

// 📊 Increment usage if trial expired & not premium
if($today > $user_info['trial_end'] && !$isPremium) {

    $month = date("m");
    $year = date("Y");

    $check_usage = $conn->query("SELECT * FROM usage_tracking 
                                 WHERE user_id='$user_id' 
                                 AND month='$month' 
                                 AND year='$year'");

    if($check_usage->num_rows > 0) {
        $conn->query("UPDATE usage_tracking 
                      SET plans_generated = plans_generated + 1 
                      WHERE user_id='$user_id' 
                      AND month='$month' 
                      AND year='$year'");
    } else {
        $conn->query("INSERT INTO usage_tracking 
                      (user_id, month, year, plans_generated)
                      VALUES 
                      ('$user_id', '$month', '$year', 1)");
    }
}

$page_title = "Your Diet Plan • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h3 class="mb-1">AI Diet Plan</h3>
            <div class="text-muted">
                Disease: <b><?php echo htmlspecialchars($disease); ?></b>
            </div>
        </div>

        <div class="text-end">
            <span class="badge <?php echo $isPremium ? 'bg-success' : 'bg-dark'; ?>">
                <?php echo $isPremium ? 'PREMIUM' : 'FREE'; ?>
            </span>
        </div>
    </div>

    <hr>

    <div class="row g-2">
        <div class="col-12 col-md-6">
            <div class="border rounded p-2 bg-light">
                <b>BMI:</b> <?php echo htmlspecialchars($bmi); ?>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="border rounded p-2 bg-light">
                <b>Calories/day:</b> <?php echo htmlspecialchars($calories); ?>
            </div>
        </div>
    </div>

    <?php if(!$isPremium && $today > $user_info['trial_end']): ?>
        <div class="alert alert-warning mt-3 mb-0">
            You are on Free plan after trial. You can generate only <b>2 diet plans per month</b>.
            Upgrade from <a href="subscription.php">Subscription</a> for unlimited access.
        </div>
    <?php elseif(!$isPremium && $today <= $user_info['trial_end']): ?>
        <div class="alert alert-success mt-3 mb-0">
            Trial Active ✅ Unlimited diet plans during trial.
        </div>
    <?php endif; ?>
</div>

<div class="row g-3 mt-2">
    <div class="col-12 col-md-6">
        <div class="card p-4 shadow-sm h-100">
            <h5 class="mb-2">Breakfast</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['breakfast']); ?></p>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card p-4 shadow-sm h-100">
            <h5 class="mb-2">Lunch</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['lunch']); ?></p>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card p-4 shadow-sm h-100">
            <h5 class="mb-2">Dinner</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['dinner']); ?></p>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card p-4 shadow-sm h-100">
            <h5 class="mb-2">Snacks</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['snacks']); ?></p>
        </div>
    </div>

    <div class="col-12">
        <div class="card p-4 shadow-sm border-danger">
            <h5 class="mb-2 text-danger">Foods to Avoid</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['avoid']); ?></p>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
    <a href="disease_selection.php" class="btn btn-secondary">Regenerate Plan</a>
    <a href="history.php" class="btn btn-outline-primary">View History</a>
    <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
</div>

<?php include("partials/footer.php"); ?>