<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<div class="sidebar">

<h4 class="text-info">CRM Panel</h4>
<hr>

<p><b><?php echo $_SESSION['admin_name']; ?></b></p>

<a href="admin_dashboard.php">🏠 Dashboard</a>
<a href="reports.php">📊 Reports</a>
<a href="chat.php">💬 Chat</a>
<a href="logout.php" style="color:#ff4d4d;">🚪 Logout</a>

</div>
