<?php
include("connection.php");
include("functions.php");
session_start();
$user_data = check_login($conn);
if (isset($user_data)){
    ($_SESSION['name'] = $rows['name']);
}else{
    header("LOCATION: staff_login.php");
}
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

?><script type="text/javascript">alert ('Patient admitted successfully !')</script><?php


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
            window.location.href = 'admit_patient.php';
        }, 5000);
    </script>
</head>
<body>
    <div class="container">
        
      
    </div>
</body>
</html>