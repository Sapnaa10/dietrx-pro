<?php
session_start();
include("db.php");
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];
$conn->query("UPDATE users SET plan_type='premium' WHERE id='$user_id'");

echo "<script>alert('Premium Activated ✅ (Demo Payment)'); window.location='subscription.php';</script>";