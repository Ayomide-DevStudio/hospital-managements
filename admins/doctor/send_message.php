<?php
session_start(); 
include_once("connection.php");
include("functions.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = test_input($_POST['message']);


    // Escape user inputs for security (prevent SQL Injection)
    $message = mysqli_real_escape_string($conn, $message);

    // check patients name first 
    $check = ""

    // Assuming you have columns for sender, message, and timestamp 
    $sql = "INSERT INTO book (doctor_name, patient_name, message, timestamp) VALUES ('patient', '$message', NOW())"; 

    if (mysqli_query($conn, $sql)) {
        echo "Patient: " . $message; // Echo back the message for immediate display 
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>