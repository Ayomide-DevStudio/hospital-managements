<?php 
session_start();
sleep(2);
require_once("connection.php");
include("functions.php");

$user_data = check_login($conn);
if (!isset($user_data)){
    //redirect to login page
    header("LOCATION: ../staff_login.php");
}

$email = 'null';




if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $email = test_input($_POST['email']);
    $msg = "<h3>Your treatment appointment has been successfully scheduled.</h3>
    <h5>Thank You for booking Appointment with Us , we look forward to your visit.</h5>";

    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email.";
    }

    $sql = "INSERT INTO user_notification (email, message) VALUES('$email', '$msg')";
    $query = mysqli_query($conn, $sql);

    if (isset($query)){
        //redirect to success page
        header ("LOCATION: success.php?type=treatment");
        die();

    }

}







mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
<style>
         @media screen and (max-width: 600px) {
             .login {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
      
    </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body>
<div class="login">
<a href="treatment.php" style="margin-left: 90%; border: none;">&times;</a>
<h2>Send Notification to Patient Account</h2>
<h4>Enter a valid email</h4>
    <form method="POST">
        <label id="emailer">Patient's Email</label>
        <input type="email" name="email" placeholder="Enter Patients email" id="emailer">
        <button name="submit">Notify</button>
    </form>
</div>
<body>