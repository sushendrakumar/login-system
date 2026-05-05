<?php
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        echo "<script>alert('Login Successful');</script>";
    } else {
        echo "<script>alert('Wrong Password'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('User Not Found'); window.location.href='index.php';</script>";
}

$conn->close();
?>