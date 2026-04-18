<?php 
session_start();
sleep(2);
require_once("connection.php");
include("functions.php");

$user_data = check_login($conn);
if (isset($user_data)){
    ($_SESSION['name'] = $rows['name']);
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
<a href="discharge_patients.php" style="margin-left: 90%; border: none;">&times;</a>
    
   
   <?php 

   
   
   ?>
</div>
<body>