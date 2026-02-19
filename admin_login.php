<?php
include "db.php";
session_start();

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {

            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['fullname'];

            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "<p style='color:red;text-align:center;'>Wrong Password!</p>";
        }
    } else {
        echo "<p style='color:red;text-align:center;'>Admin Not Found!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>

body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #fff3d6, #ffe0b3, #ffd699);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* Card */
.container {
    width: 400px;
    padding: 40px;
    border-radius: 22px;
    background: rgba(255,255,255,0.96);
    backdrop-filter: blur(10px);
    box-shadow: 0 0 30px rgba(255,153,51,0.35);
}

/* Heading */
h2 {
    text-align: center;
    color: #ff6600;
    margin-bottom: 25px;
    font-size: 26px;
}

/* Labels */
label {
    font-weight: 600;
    color: #6b3e00;
}

/* Inputs */
input {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 15px;
    transition: 0.3s;
}

input:focus {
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
    font-size: 16px;
    font-weight: bold;
    letter-spacing: 0.6px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255,102,0,0.35);
}

/* Back link */
a {
    display: block;
    text-align: center;
    margin-top: 12px;
    color: #ff6600;
    font-weight: bold;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

</style>
</head>

<body>

<div class="container">

<h2>Hare Krishna 🙏<br>Admin Login</h2>

<form method="POST">

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<button name="login">Login</button>

<a href="index.php">← Back to Home</a>

</form>

</div>

</body>
</html>
