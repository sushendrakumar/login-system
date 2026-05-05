let generatedOTP = "";

function sendOTP() {
    let mobile = document.getElementById("mobile").value;

    if (mobile.length !== 10 || isNaN(mobile)) {
        document.getElementById("otpMessage").innerText = "Enter valid 10-digit mobile number";
        return;
    }

    generatedOTP = Math.floor(100000 + Math.random() * 900000).toString();

    alert("Demo OTP: " + generatedOTP);

    document.getElementById("otpMessage").innerText = "OTP Sent Successfully!";
}

document.querySelector("form").addEventListener("submit", function(e) {
    let enteredOTP = document.getElementById("otpInput").value;

    if (enteredOTP !== generatedOTP) {
        e.preventDefault();
        document.getElementById("otpMessage").innerText = "Invalid OTP!";
    }
});