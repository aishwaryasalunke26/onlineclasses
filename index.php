<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>ISKCON Online Classes Registration</title>

<style>

body {
    font-family: 'Segoe UI', sans-serif;

    /* Devotional Gradient Background (No Image) */
    background: linear-gradient(135deg, #fff3d6, #ffe0b3, #ffd699);

    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}

/* Card Container */
.container {
    width: 430px;
    padding: 38px 45px;
    border-radius: 22px;

    background: rgba(255,255,255,0.96);
    backdrop-filter: blur(10px);

    box-shadow: 0 0 30px rgba(255,153,51,0.35);
}

/* Heading */
h1 {
    text-align: center;
    color: #ff6600;
    margin-bottom: 5px;
    font-size: 30px;
    letter-spacing: 1px;
}

h2 {
    text-align: center;
    color: #8B4513;
    margin-bottom: 22px;
    font-size: 20px;
}

/* Divider */
.divider {
    height: 2px;
    background: linear-gradient(to right, transparent, #ff9933, transparent);
    margin-bottom: 22px;
}

/* Labels */
label {
    font-weight: 600;
    color: #6b3e00;
}

/* Inputs */
input, select {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 16px;

    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 15px;

    transition: 0.3s;
}

input:focus, select:focus {
    border-color: #ff9933;
    box-shadow: 0 0 6px rgba(255,153,51,0.4);
    outline: none;
}

/* Button */
button {
    width: 100%;
    padding: 13px;

    border: none;
    border-radius: 10px;

    background: linear-gradient(45deg,#ff9933,#ff6600);
    color: white;

    font-size: 17px;
    font-weight: bold;
    letter-spacing: 0.6px;

    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255,102,0,0.35);
}

/* Admin Link */
a {
    display: block;
    text-align: center;
    margin-top: 14px;
    color: #ff6600;
    font-weight: bold;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Error */
.error {
    color: #ff4444;
    font-size: 14px;
    margin-top: -10px;
    margin-bottom: 12px;
}

/* Footer */
.footer {
    text-align: center;
    font-size: 13px;
    color: #555;
    margin-top: 18px;
}

</style>

<script>
function validateMobile(){

    let mobile = document.getElementById("mobile").value;
    let error = document.getElementById("mobileError");

    let regex = /^[0-9]{10}$/;

    if(!regex.test(mobile)){
        error.innerHTML = "Mobile number must be exactly 10 digits";
        return false;
    }

    error.innerHTML = "";
    return true;
}
</script>

</head>

<body>

<div class="container">

    <h1>Hare Krishna 🙏</h1>
    <h2>Online Classes Registration</h2>

    <div class="divider"></div>

    <form action="submit.php" method="POST" onsubmit="return validateMobile();">

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>

        <label>Mode</label>
        <select name="mode" required>
            <option value="">Select Mode</option>
            <option>Online</option>
            <option>Offline</option>
            <option>Online + Offline</option>
        </select>

        <label>Mobile Number</label>
        <input
            type="text"
            name="mobile"
            id="mobile"
            maxlength="10"
            pattern="[0-9]{10}"
            required
        >

        <div id="mobileError" class="error"></div>

        <button type="submit">Register Now</button>

    </form>

    <a href="admin_login.php">Admin Login</a>

    <div class="footer">
        ISKCON Seva • Online Classes System ✨
    </div>

</div>

</body>
</html>
