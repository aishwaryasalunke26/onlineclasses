<?php
include "db.php";
session_start();

if (!isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit();
}

$name = $_POST['name'];
$gender = $_POST['gender'];
$mode = $_POST['mode'];
$mobile = $_POST['mobile'];

$status = "Pending";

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

    /* Insert for Aishwarya */
    $assigned_admin1 = "Aishwarya Mataji";
    $mode1 = "Online";

    $stmt1 = $conn->prepare("INSERT INTO students (name, gender, mode, mobile, assigned_admin, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt1->bind_param("ssssss", $name, $gender, $mode1, $mobile, $assigned_admin1, $status);
    $stmt1->execute();

    /* Insert for Sakshi */
    $assigned_admin2 = "Sakshi Mataji";
    $mode2 = "Offline";

    $stmt2 = $conn->prepare("INSERT INTO students (name, gender, mode, mobile, assigned_admin, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param("ssssss", $name, $gender, $mode2, $mobile, $assigned_admin2, $status);
    $stmt2->execute();
}

header("Location: admin_dashboard.php");
exit();
?>
