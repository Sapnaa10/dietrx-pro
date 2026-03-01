<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
$message = "";

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];

    $conn->query("UPDATE users SET 
        name='$name',
        age='$age',
        weight='$weight',
        height='$height'
        WHERE id='$user_id'
    ");

    $message = "Profile Updated Successfully!";
    $user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
}

$page_title = "Profile • DietRx Pro";
include("partials/header.php");
?>

<div class="card p-4 shadow-sm mx-auto" style="max-width:600px;">
    <h3>My Profile</h3>

    <?php if($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control mb-2"
               value="<?php echo $user['name']; ?>" required>

        <label class="form-label">Age</label>
        <input type="number" name="age" class="form-control mb-2"
               value="<?php echo $user['age']; ?>">

        <label class="form-label">Weight</label>
        <input type="number" step="0.1" name="weight" class="form-control mb-2"
               value="<?php echo $user['weight']; ?>">

        <label class="form-label">Height</label>
        <input type="number" name="height" class="form-control mb-3"
               value="<?php echo $user['height']; ?>">

        <button type="submit" name="update" class="btn btn-primary w-100">
            Update Profile
        </button>
    </form>
</div>

<?php include("partials/footer.php"); ?>