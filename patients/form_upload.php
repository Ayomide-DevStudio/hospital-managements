<?php
include("connection.php");
include("functions.php");
session_start();
$user_data = check_login($conn);


?>


<!DOCTYPE html>
<html>
<head>
    <style>
        body{
            background-color: #606060FF;
            color: #D6ED17FF;
        }
        .container {
            text-align: center;
            margin-top: 100px;
        }
    </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
    <script>
        setTimeout(function() {
            window.location.href = 'welcome.php';
        }, 5000);
    </script>
</head>
<body>
    <div class="container">
        <h1>Appointment Request Submitted Successfully!</h1>
        <p>Thank you for booking your appointment, Our team will get back to you shortly.</p>
    </div>
</body>
</html>