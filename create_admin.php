<?php
include "db.php";

$admins = [
    ["admin1", "1234", "Shubham Prabhu"],
    ["admin2", "1234", "Aishwarya Mataji"],
    ["admin3", "1234", "Admin Three"],
    ["admin4", "1234", "Admin Four"],
    ["admin5", "1234", "Admin Five"]
];

foreach ($admins as $a) {
    $username = $a[0];
    $password = password_hash($a[1], PASSWORD_DEFAULT);
    $fullname = $a[2];

    $stmt = $conn->prepare("INSERT INTO admins (username, password, fullname) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $fullname);
    $stmt->execute();
}

echo "Admins Created Successfully!";
?>
