<?php
require "config.php";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $email = $_POST["email"];

    if ($firstname === '' && $lastname === '' && $email === '') {
        return("Please fill in all fields.");
    }

    $sql = "INSERT INTO subscriptions (first_name, last_name, email) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "sss", $firstname, $lastname, $email);

    if (!mysqli_stmt_execute($stmt)) {
        return("Execute failed: " . mysqli_stmt_error($stmt));
    }

    header("Location: data.php");
    exit();

}
?>