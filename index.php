<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Login System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="background"></div>

<div class="container">
    <div class="card">
        <h2>3D Login System</h2>

        <!-- Register Form -->
        <form action="register.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <input type="text" name="mobile" id="mobile" placeholder="Mobile Number" required maxlength="10">

            <div class="otp-box">
                <input type="text" name="otp" id="otpInput" placeholder="Enter OTP" required maxlength="6">
                <button type="button" class="otp-btn" onclick="sendOTP()">Send OTP</button>
            </div>

            <button type="submit" class="main-btn">Register</button>
        </form>

        <hr>

        <!-- Login Form -->
        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="main-btn">Login</button>
        </form>

        <p id="otpMessage"></p>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>