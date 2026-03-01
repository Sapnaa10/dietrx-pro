<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = "";
$category = "";
$weight = "";
$feet = "";
$inches = "";

if(isset($_POST['calculate'])) {

    $weight = $_POST['weight'];
    $feet = $_POST['feet'];
    $inches = $_POST['inches'];

    // Call Python BMI script
    $output = shell_exec("py bmi.py $weight $feet $inches");

    $lines = explode("\n", trim($output));
    $result = $lines[0] ?? "";
    $category = $lines[1] ?? "";

    // Save into database
    if($result != ""){
        $conn->query("INSERT INTO bmi_records 
        (user_id, weight, feet, inches, bmi, category) 
        VALUES 
        ('$user_id', '$weight', '$feet', '$inches', '$result', '$category')");
    }
}

$page_title = "BMI Calculator • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="mb-0">BMI Calculator</h3>
        <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Back to Dashboard</a>
    </div>
    <p class="text-muted mt-2 mb-0">Enter your weight and height to calculate BMI.</p>
</div>

<div class="card p-4 shadow-sm mt-4">
    <form method="POST">
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Weight (kg)</label>
                <input type="number" step="0.1" name="weight" class="form-control"
                       placeholder="e.g. 50" required value="<?php echo htmlspecialchars($weight); ?>">
            </div>

            <div class="col-6">
                <label class="form-label">Height (feet)</label>
                <input type="number" name="feet" class="form-control"
                       placeholder="e.g. 5" required value="<?php echo htmlspecialchars($feet); ?>">
            </div>

            <div class="col-6">
                <label class="form-label">Height (inches)</label>
                <input type="number" name="inches" class="form-control"
                       placeholder="e.g. 2" required value="<?php echo htmlspecialchars($inches); ?>">
            </div>
        </div>

        <button type="submit" name="calculate" class="btn btn-success w-100 mt-4">
            Calculate BMI
        </button>
    </form>

    <?php if($result): ?>
        <div class="alert alert-info mt-4 mb-0 text-center">
            <h4 class="mb-1">Your BMI: <?php echo htmlspecialchars($result); ?></h4>
            <div class="fw-semibold">Category: <?php echo htmlspecialchars($category); ?></div>
            <small class="text-muted">Saved in your BMI history ✅</small>
        </div>
    <?php endif; ?>
</div>

<div class="card p-4 shadow-sm mt-4">
    <h5 class="mb-2">BMI Categories (Reference)</h5>
    <ul class="mb-0">
        <li><b>Underweight:</b> Less than 18.5</li>
        <li><b>Normal:</b> 18.5 – 24.9</li>
        <li><b>Overweight:</b> 25 – 29.9</li>
        <li><b>Obese:</b> 30 or more</li>
    </ul>
</div>

<?php include("partials/footer.php"); ?>
