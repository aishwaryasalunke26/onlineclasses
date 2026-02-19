<?php
include "db.php";

$name = $_POST['name'];
$gender = $_POST['gender'];
$mode = $_POST['mode'];
$mobile = $_POST['mobile'];

$status = "Pending";

/* ===== MODE LOGIC ===== */

if ($mode == "Online") {

    $assigned_admin = "Aishwarya Mataji";

    $stmt = $conn->prepare("INSERT INTO students (name, gender, mode, mobile, assigned_admin, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $gender, $mode, $mobile, $assigned_admin, $status);
    $stmt->execute();
}

elseif ($mode == "Offline") {

    $assigned_admin = "Sakshi Mataji";

    $stmt = $conn->prepare("INSERT INTO students (name, gender, mode, mobile, assigned_admin, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $gender, $mode, $mobile, $assigned_admin, $status);
    $stmt->execute();
}

elseif ($mode == "Online + Offline") {

    $assigned_admin1 = "Aishwarya Mataji";
    $mode1 = "Online";

    $stmt1 = $conn->prepare("INSERT INTO students (name, gender, mode, mobile, assigned_admin, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt1->bind_param("ssssss", $name, $gender, $mode1, $mobile, $assigned_admin1, $status);
    $stmt1->execute();

    $assigned_admin2 = "Sakshi Mataji";
    $mode2 = "Offline";

    $stmt2 = $conn->prepare("INSERT INTO students (name, gender, mode, mobile, assigned_admin, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param("ssssss", $name, $gender, $mode2, $mobile, $assigned_admin2, $status);
    $stmt2->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registration Success</title>
<style>
body{
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #fff3d6, #ffe0b3, #ffd699);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 0 30px rgba(255,153,51,0.4);
    text-align:center;
    width:420px;
}

h2{
    color:#ff6600;
}

p{
    color:#6b3e00;
    font-size:16px;
}

a{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:linear-gradient(45deg,#ff9933,#ff6600);
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}

a:hover{
    box-shadow:0 8px 20px rgba(255,102,0,0.4);
}
</style>
</head>
<body>

<div class="card">
    <h2>Hare Krishna 🙏</h2>
    <p><strong>Registration Successful!</strong></p>
    <p>Thank you for registering in ISKCON Online Classes.</p>
    <a href="index.php">Go Back to Home</a>
</div>

</body>
</html>
