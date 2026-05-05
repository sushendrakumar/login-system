<?php
include 'db.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$mobile = $_POST['mobile'];
$otp = $_POST['otp'];

$sql = "INSERT INTO users (username, password, mobile, otp)
VALUES ('$username', '$password', '$mobile', '$otp')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Registration Successful'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>