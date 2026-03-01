<?php
session_start();
include("db.php");

$message = "";

if(isset($_POST['reset'])){
    $email = $_POST['email'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        $message = "Demo Mode: Password reset link sent to your email.";
    } else {
        $message = "Email not found.";
    }
}

$page_title = "Forgot Password • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm mx-auto" style="max-width:500px;">
    <h3>Forgot Password</h3>

    <?php if($message): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label class="form-label">Enter Registered Email</label>
        <input type="email" name="email" class="form-control mb-3" required>
        <button type="submit" name="reset" class="btn btn-primary w-100">
            Reset Password
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="login.php">Back to Login</a>
    </div>
</div>

<?php include("partials/footer.php"); ?>