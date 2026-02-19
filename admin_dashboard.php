<?php 
include "db.php";
session_start();

if (!isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'];

/* ===== INCLUDE NEW LAYOUT ===== */
include "layout_header.php";
include "sidebar.php";
include "topbar.php";
?>

<div class="main-content">

<h2 class="mb-3">Welcome <?php echo $admin_name; ?></h2>

<hr>

<?php
/* ===== SHOW ADD FORM ONLY FOR ADMIN1 ===== */
if ($admin_name == "Shubham Prabhu") {
?>

<h4>Add Student (Admin Side)</h4>

<form action="admin_add_student.php" method="POST" class="row g-3">

<div class="col-md-3">
<input type="text" name="name" class="form-control" placeholder="Name" required>
</div>

<div class="col-md-2">
<select name="gender" class="form-control" required>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>
</div>

<div class="col-md-2">
<select name="mode" class="form-control" required>
<option value="Online">Online</option>
<option value="Offline">Offline</option>
<option value="Online + Offline">Online + Offline</option>
</select>
</div>

<div class="col-md-3">
<input type="text" name="mobile" class="form-control" placeholder="Mobile" required>
</div>

<div class="col-md-2">
<button type="submit" class="btn btn-primary w-100">Add</button>
</div>

</form>

<hr>

<?php } ?>

<h4>Student List</h4>

<form method="GET" class="mb-3">
<input type="text" name="search" class="form-control" placeholder="Search by Name or Mobile">
</form>

<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">

<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Gender</th>
<th>Mode</th>
<th>Mobile</th>
<th>Status</th>
<th>Assigned Admin</th>
<th>Date</th>

<?php
if ($admin_name != "Shubham Prabhu") {
    echo "<th>Action</th>";
}
?>
</tr>

<?php

$search = isset($_GET['search']) ? $_GET['search'] : "";

/* ADMIN1 SEE ALL */
if ($admin_name == "Shubham Prabhu") {

    if ($search != "") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? OR mobile LIKE ? ORDER BY created_at DESC");
        $like = "%$search%";
        $stmt->bind_param("ss", $like, $like);
    } else {
        $stmt = $conn->prepare("SELECT * FROM students ORDER BY created_at DESC");
    }

} else {

    if ($search != "") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE assigned_admin=? AND (name LIKE ? OR mobile LIKE ?) ORDER BY created_at DESC");
        $like = "%$search%";
        $stmt->bind_param("sss", $admin_name, $like, $like);
    } else {
        $stmt = $conn->prepare("SELECT * FROM students WHERE assigned_admin=? ORDER BY created_at DESC");
        $stmt->bind_param("s", $admin_name);
    }
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {

$statusColor = "secondary";

if ($row['status'] == "Confirmed") $statusColor = "success";
if ($row['status'] == "Not Received") $statusColor = "warning";
if ($row['status'] == "Not Interested") $statusColor = "danger";

echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['gender']}</td>
<td>{$row['mode']}</td>
<td>{$row['mobile']}</td>
<td><span class='badge bg-$statusColor'>{$row['status']}</span></td>
<td>{$row['assigned_admin']}</td>
<td>{$row['created_at']}</td>";

if ($admin_name != "Shubham Prabhu") {

echo "<td>";

/* NORMAL ADMINS */
if ($admin_name != "Mansavi Mataji" && $admin_name != "Vidhya Mataji") {

echo "
<a class='btn btn-success btn-sm' href='update_status.php?id={$row['id']}&action=confirm'>Confirm</a>
<a class='btn btn-warning btn-sm' href='update_status.php?id={$row['id']}&action=not_received'>Not Received</a>
<a class='btn btn-danger btn-sm' href='update_status.php?id={$row['id']}&action=not_interested'>Not Interested</a>
";

}

/* ADMIN 3 & 5 */
if ($admin_name == "Mansavi Mataji" || $admin_name == "Vidhya Mataji") {

echo "
<a class='btn btn-dark btn-sm' href='update_status.php?id={$row['id']}&action=adding_done'>
Adding Done
</a>
";

}

echo "</td>";
}

echo "</tr>";
}
?>

</table>
</div>

</div>

</body>
</html>
