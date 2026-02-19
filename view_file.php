<?php

if(!isset($_GET['file'])){
    echo "File not found";
    exit();
}

$file = basename($_GET['file']);
$path = "uploads/" . $file;

if(!file_exists($path)){
    echo "File does not exist";
    exit();
}

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

?>
<!DOCTYPE html>
<html>
<head>
<title>View File</title>
<style>
body{
background:#111;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}
img{
max-width:90%;
max-height:90%;
border-radius:10px;
}
</style>
</head>
<body>

<?php
if(in_array($ext,['jpg','jpeg','png','gif','webp'])){
echo "<img src='$path'>";
}else{
echo "<a style='color:white;font-size:20px;' href='$path' download>Download File</a>";
}
?>

</body>
</html>
