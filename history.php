<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$plans = $conn->query("SELECT * FROM diet_plans 
                       WHERE user_id='$user_id' 
                       ORDER BY created_at DESC");

$page_title = "Diet History • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="mb-0">Your Diet History</h3>
        <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Back to Dashboard</a>
    </div>
    <p class="text-muted mt-2 mb-0">
        View all previously generated diet plans.
    </p>
</div>

<div class="card p-4 shadow-sm mt-4">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Disease</th>
                    <th>BMI</th>
                    <th>Calories</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $plans->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    <td><?php echo htmlspecialchars($row['disease']); ?></td>
                    <td><?php echo htmlspecialchars($row['bmi']); ?></td>
                    <td><?php echo htmlspecialchars($row['calories']); ?></td>
                    <td>
                        <a href="view_plan.php?id=<?php echo $row['id']; ?>" 
                           class="btn btn-sm btn-primary">
                           View
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("partials/footer.php"); ?>