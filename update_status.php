<?php
include "db.php";
session_start();

if (!isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit();
}

$current_admin = $_SESSION['admin_name'];

if (isset($_GET['id']) && isset($_GET['action'])) {

    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == "confirm") {

        $stmt = $conn->prepare("SELECT mode FROM students WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $mode = $row['mode'];
        $new_status = "Confirmed";

        if ($mode == "Online" && $current_admin == "Aishwarya Mataji") {
            $new_admin = "Mansavi Mataji";
        }
        elseif ($mode == "Offline" && $current_admin == "Sakshi Mataji") {
            $new_admin = "Vidhya Mataji";
        }
        else {
            $new_admin = $current_admin;
        }

        $stmt = $conn->prepare("UPDATE students SET status=?, assigned_admin=? WHERE id=?");
        $stmt->bind_param("ssi", $new_status, $new_admin, $id);
        $stmt->execute();
    }

    elseif ($action == "not_received") {

        $new_status = "Not Received";
        $stmt = $conn->prepare("UPDATE students SET status=? WHERE id=?");
        $stmt->bind_param("si", $new_status, $id);
        $stmt->execute();
    }

    elseif ($action == "not_interested") {

        $new_status = "Not Interested";
        $stmt = $conn->prepare("UPDATE students SET status=? WHERE id=?");
        $stmt->bind_param("si", $new_status, $id);
        $stmt->execute();
    }

    /* ✅ SOFT DELETE */
    elseif ($action == "adding_done") {

        /* STEP 1 → COPY TO HISTORY TABLE */
        $stmt = $conn->prepare("
            INSERT INTO students_history
            SELECT * FROM students WHERE id=?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        /* STEP 2 → DELETE FROM MAIN TABLE */
        $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

header("Location: admin_dashboard.php");
exit();
?>
