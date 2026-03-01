<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$diseases = $conn->query("SELECT * FROM diseases ORDER BY name ASC");

$page_title = "Select Disease • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="mb-0">Select Your Disease</h3>
        <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Back to Dashboard</a>
    </div>
    <p class="text-muted mt-2 mb-0">
        Choose your medical condition to generate a personalized AI diet plan.
    </p>
</div>

<div class="card p-4 shadow-sm mt-4">
    <form method="POST" action="diet_plan.php">
        
        <label class="form-label fw-semibold">Disease</label>
        
        <select name="disease" class="form-select mb-3" required>
            <option value="">-- Select Disease --</option>
            <?php while($d = $diseases->fetch_assoc()): ?>
                <option value="<?php echo htmlspecialchars($d['name']); ?>">
                    <?php echo htmlspecialchars($d['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="btn btn-primary w-100">
            Generate AI Diet Plan
        </button>

    </form>
</div>

<div class="card p-4 shadow-sm mt-4">
    <h5>How It Works</h5>
    <ul class="mb-0">
        <li>System checks your BMI and subscription status.</li>
        <li>AI engine generates a disease-based diet plan.</li>
        <li>The diet plan is saved in your history automatically.</li>
    </ul>
</div>

<?php include("partials/footer.php"); ?>>