<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "subs";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    return("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

?>