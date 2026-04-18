<?php 
session_start();
include("connection.php");
include("functions.php");
$user_data = check_login($conn);
if (isset($user_data)){
    ($_SESSION['name'] = $rows['name']); 
}


// if ($user_data = check_login($conn)) {
//     //echo "Welcome ";
// } else{
//     //da were pada!
//     header("LOCATION: reset.php");
// }





?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
    <title>Select Designation</title>
</head>
<body>
    <div class="all" style="margin-top: 40px;">
            <a href="validate_nurse.php">NURSE</a>
            <a href="0">DOCTOR</a>
            <a href="validate_pharmacists.php">PHARMACISTS</a>
            <a  href="validate_receptionist.php">RECEPTIONIST</a>
    
    
    </div>
          
</body>
</html>