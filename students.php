<?php
include "db.php";
session_start();

if (!isset($_SESSION['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}

$current_admin = $_SESSION['admin_username'];

include "layout_header.php";
include "sidebar.php";
include "topbar.php";
?>

<div class="main-content">

<h2>Private Admin Chat</h2>
<hr>

<div style="display:flex; background:white; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">

<!-- LEFT SIDE: ADMIN LIST -->
<div style="width:250px; border-right:1px solid #ddd; padding:15px;">

<h5>Admins</h5>
<hr>

<?php
$stmt = $conn->prepare("SELECT username FROM admins WHERE username != ?");
$stmt->bind_param("s", $current_admin);
$stmt->execute();
$admins = $stmt->get_result();

while($row = $admins->fetch_assoc()){
    echo "<p>
        <a href='chat.php?user={$row['username']}' style='text-decoration:none;'>
            {$row['username']}
        </a>
    </p>";
}
?>

</div>


<!-- RIGHT SIDE: CHAT AREA -->
<div style="flex:1; padding:20px;">

<?php
$chat_with = isset($_GET['user']) ? $_GET['user'] : '';

if($chat_with){
?>

<h5>Chat with <?php echo $chat_with; ?></h5>
<hr>

<div style="height:350px; overflow-y:auto; border:1px solid #ddd; padding:15px; background:#f9f9f9; border-radius:8px;">

<?php
$stmt = $conn->prepare("
SELECT * FROM admin_messages
WHERE (sender_username=? AND receiver_username=?)
   OR (sender_username=? AND receiver_username=?)
ORDER BY created_at ASC
");

$stmt->bind_param("ssss", 
    $current_admin, $chat_with, 
    $chat_with, $current_admin
);

$stmt->execute();
$messages = $stmt->get_result();

while($msg = $messages->fetch_assoc()){

    if($msg['sender_username'] == $current_admin){
        echo "<p><b>{$current_admin}:</b> {$msg['message']}</p>";
    } else {
        echo "<p><b>{$chat_with}:</b> {$msg['message']}</p>";
    }
}
?>

</div>

<br>

<form method="POST" class="d-flex">
    <input type="text" name="message" class="form-control me-2" placeholder="Type message..." required>
    <button name="send" class="btn btn-primary">Send</button>
</form>

<?php
if(isset($_POST['send'])){

    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO admin_messages (sender_username, receiver_username, message) VALUES (?,?,?)");
    $stmt->bind_param("sss", $current_admin, $chat_with, $message);
    $stmt->execute();

    header("Location: chat.php?user=$chat_with");
}
?>

<?php
} else {
    echo "<p>Select an admin from left side to start chat.</p>";
}
?>

</div>

</div>

</div>

</body>
</html>
