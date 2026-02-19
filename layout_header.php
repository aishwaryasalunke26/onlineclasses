<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    background:#f4f6f9;
    font-family:Arial, sans-serif;
}

/* Sidebar */
.sidebar{
    width:240px;
    height:100vh;
    background:#1e1e2f;
    position:fixed;
    color:white;
    padding:20px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
}

.sidebar a:hover{
    background:#343a40;
}

/* Top Navbar */
.topbar{
    margin-left:240px;
    height:60px;
    background:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 20px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

/* Main Content */
.main-content{
    margin-left:240px;
    padding:20px;
    margin-top:10px;
}

/* Card */
.card-custom{
    border:none;
    border-radius:10px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}
</style>
</head>
<body>
