<?php
include "db.php";
session_start();

if (!isset($_SESSION['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}

$current_admin = $_SESSION['admin_username'];
$chat_with = isset($_GET['user']) ? $_GET['user'] : '';

/* SEND MESSAGE */
if(isset($_POST['send']) && $chat_with){

$message = trim($_POST['message']);
$file_name = "";

if(isset($_FILES['file']) && $_FILES['file']['name']!=""){

$file_name = time()."_".basename($_FILES['file']['name']);
$target = "uploads/".$file_name;

move_uploaded_file($_FILES['file']['tmp_name'],$target);

$message .= "[FILE:$file_name]";
}

if($message!=""){
$stmt=$conn->prepare("INSERT INTO admin_messages (sender_username,receiver_username,message) VALUES (?,?,?)");
$stmt->bind_param("sss",$current_admin,$chat_with,$message);
$stmt->execute();
}

header("Location: chat.php?user=".$chat_with);
exit();
}

/* DELETE MESSAGE */
if(isset($_GET['delete'])){
$id=$_GET['delete'];
$conn->query("DELETE FROM admin_messages WHERE id='$id' AND sender_username='$current_admin'");
header("Location: chat.php?user=".$chat_with);
exit();
}

include "layout_header.php";
include "sidebar.php";
include "topbar.php";
?>

<style>
.chat-box{
height:400px;
overflow-y:auto;
background:#ece5dd;
padding:15px;
border-radius:10px;
}

.msg{
padding:10px;
margin:8px 0;
border-radius:10px;
max-width:65%;
word-wrap:break-word;
}

.me{ background:#dcf8c6; margin-left:auto; }
.other{ background:white; }

.time{
font-size:11px;
color:gray;
text-align:right;
}

.delete{
font-size:10px;
color:red;
text-decoration:none;
}

img{
max-width:200px;
border-radius:10px;
margin-top:5px;
}
</style>

<div class="main-content">

<h2>Private Admin Chat</h2>

<div style="display:flex;background:white;border-radius:10px;">

<!-- ADMIN LIST -->
<div style="width:250px;border-right:1px solid #ddd;padding:15px;">

<h5>Admins</h5>

<?php
$stmt=$conn->prepare("SELECT username FROM admins WHERE username != ?");
$stmt->bind_param("s",$current_admin);
$stmt->execute();
$admins=$stmt->get_result();

while($row=$admins->fetch_assoc()){
$user_safe=htmlspecialchars($row['username']);
echo "<p><a href='chat.php?user=$user_safe'>$user_safe</a></p>";
}
?>

</div>

<!-- CHAT AREA -->
<div style="flex:1;padding:20px;">

<?php if($chat_with){ ?>

<h5>Chat with <?php echo htmlspecialchars($chat_with); ?></h5>

<div class="chat-box" id="chatBox">

<?php
$stmt=$conn->prepare("
SELECT * FROM admin_messages
WHERE (sender_username=? AND receiver_username=?)
OR (sender_username=? AND receiver_username=?)
ORDER BY created_at ASC
");

$stmt->bind_param("ssss",$current_admin,$chat_with,$chat_with,$current_admin);
$stmt->execute();
$messages=$stmt->get_result();

while($msg=$messages->fetch_assoc()){

$sender=$msg['sender_username'];
$text=$msg['message'];
$time=date("h:i A",strtotime($msg['created_at']));

/* FILE + IMAGE PREVIEW LOGIC */
if(strpos($text,"[FILE:")!==false){

$file=str_replace(["[FILE:","]"],"",$text);
$filePath="uploads/".$file;

$ext=strtolower(pathinfo($filePath,PATHINFO_EXTENSION));

if(in_array($ext,['jpg','jpeg','png','gif','webp'])){
$text="<a href='view_file.php?file=$file' target='_blank'>
<img src='$filePath' style='cursor:pointer'>
</a>";

}else{
$text="📎 <a href='$filePath' target='_blank'>Download File</a>";
}

}else{
$text=htmlspecialchars($text);
}

if($sender==$current_admin){

echo "<div class='msg me'>
$text
<div class='time'>$time</div>
<a class='delete' href='chat.php?user=$chat_with&delete=".$msg['id']."'>Delete</a>
</div>";

}else{

echo "<div class='msg other'>
$text
<div class='time'>$time</div>
</div>";

}
}
?>

</div>

<br>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="message" placeholder="Type message..." style="width:60%;padding:10px;">

<input type="file" name="file">

<button name="send">Send</button>

</form>

<!-- AUTO SCROLL -->
<script>
var box=document.getElementById("chatBox");
box.scrollTop=box.scrollHeight;
</script>

<!-- AUTO REFRESH -->
<script>
setInterval(function(){
var xhr=new XMLHttpRequest();
xhr.open("GET","chat.php?user=<?php echo $chat_with;?>",true);
xhr.onload=function(){
var parser=new DOMParser();
var doc=parser.parseFromString(xhr.responseText,"text/html");
document.getElementById("chatBox").innerHTML=doc.getElementById("chatBox").innerHTML;
};
xhr.send();
},4000);
</script>

<?php } else { ?>

<p>Select admin to start chat</p>

<?php } ?>

</div>
</div>
</div>

</body>
</html>
