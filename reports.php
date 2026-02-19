<?php
include "db.php";
session_start();

if (!isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'];

/* ===== INCLUDE SAME LAYOUT AS DASHBOARD ===== */
include "layout_header.php";
include "sidebar.php";
include "topbar.php";
?>

<div class="main-content">

<h2>Reports</h2>
<hr>

<form method="GET" class="mb-3">
From: <input type="date" name="from">
To: <input type="date" name="to">
<button type="submit" class="btn btn-primary">Filter</button>
</form>

<?php
/* ===== LOGIC NOT CHANGED ===== */
if(isset($_GET['from']) && isset($_GET['to'])){

$from = $_GET['from'];
$to = $_GET['to'];

$stmt = $conn->prepare("SELECT * FROM students WHERE DATE(created_at) BETWEEN ? AND ?");
$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">

<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php
while($row = $result->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['status']}</td>
<td>{$row['created_at']}</td>
</tr>";
}
?>

</table>
</div>

<?php } ?>

</div>

</body>
</html>
