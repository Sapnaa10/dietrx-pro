<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

$plan = $conn->query("SELECT * FROM diet_plans 
                      WHERE id='$id' 
                      AND user_id='$user_id'");

$data = $plan->fetch_assoc();
if(!$data){
    header("Location: history.php");
    exit;
}

$page_title = "View Diet Plan • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="mb-0">Diet Plan Details</h3>
        <a href="history.php" class="btn btn-outline-secondary btn-sm">Back to History</a>
    </div>

    <hr>

    <p><strong>Disease:</strong> <?php echo htmlspecialchars($data['disease']); ?></p>
    <p><strong>BMI:</strong> <?php echo htmlspecialchars($data['bmi']); ?></p>
    <p><strong>Calories:</strong> <?php echo htmlspecialchars($data['calories']); ?></p>
</div>

<div class="row g-3 mt-2">
    <div class="col-12 col-md-6">
        <div class="card p-4 shadow-sm">
            <h5>Breakfast</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['breakfast']); ?></p>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card p-4 shadow-sm">
            <h5>Lunch</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['lunch']); ?></p>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card p-4 shadow-sm">
            <h5>Dinner</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['dinner']); ?></p>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card p-4 shadow-sm">
            <h5>Snacks</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['snacks']); ?></p>
        </div>
    </div>

    <div class="col-12">
        <div class="card p-4 shadow-sm border-danger">
            <h5 class="text-danger">Foods to Avoid</h5>
            <p class="mb-0"><?php echo htmlspecialchars($data['avoid']); ?></p>
        </div>
    </div>
</div>

<?php include("partials/footer.php"); ?>