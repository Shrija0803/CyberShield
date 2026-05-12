<?php
$conn = mysqli_connect("localhost", "root", "", "cyberdb");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Database Connected Successfully!";
}
?>