<?php
include("db.php");

if(isset($_POST['signup'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];

    $trial_start = date("Y-m-d");
    $trial_end = date("Y-m-d", strtotime("+15 days"));

    $sql = "INSERT INTO users 
    (name,email,password,age,gender,weight,height,trial_start,trial_end)
    VALUES 
    ('$name','$email','$password','$age','$gender','$weight','$height','$trial_start','$trial_end')";

    if($conn->query($sql)) {
        echo "<script>alert('Signup Successful! 15 Days Free Trial Activated'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
 $page_title = "signup• DietRx Pro"; include("partials/header.php");
  ?>

<!DOCTYPE html>
<html>
<head>
<title>Signup</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Signup</h2>

<form method="POST">
<input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input type="number" name="age" class="form-control mb-2" placeholder="Age" required>
<input type="text" name="gender" class="form-control mb-2" placeholder="Gender" required>
<input type="number" step="0.1" name="weight" class="form-control mb-2" placeholder="Weight (kg)" required>
<input type="number" step="0.1" name="height" class="form-control mb-2" placeholder="Height (cm)" required>

<button type="submit" name="signup" class="btn btn-success">Signup</button>
</form>

<?php include("partials/footer.php"); ?>