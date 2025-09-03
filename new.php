<?php
include 'conn.php';
session_start();

if ($_SESSION['role'] == 'admin') {
    $sql = "SELECT * FROM admin_view";
} else {
    $sql = "SELECT * FROM user_view";
}

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    echo "Name: " . $row['user_name'] . "<br>";
    // display other fields
}
?>
