<?php 
session_start();
sleep(2);
// include_once("generate.php");
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
   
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
<a href="welcome_nurse.php" style="margin-left: 90%; border: none;">&times;</a>
    <h2>Generate Id for Patient</h2><br><br>
   <form method="POST" action="generate.php">
        <label for="dob">Patient DOB</label>
        <input type="date" name="dob" id="dob" required>
        <label for="fname">Patient's Firstname</label>
        <input type="text" name="fname" id="fname"placeholder="enter patient's first name" required>
        <label for="mname">Patient's Middlename</label>
        <input type="text" name="mname" id="mname"placeholder="enter patient's middlename" required>
        <label for="fname">Patient's Lastname</label>
        <input type="text" name="lname" id="lname"placeholder="enter patient's last name" required>
        <label for="fname">Patient's Email</label>
        <input type="text" name="email" id="fname"placeholder="enter patient's valid email" required>
       
        <button type="submit" name="generate" >Generate Id</button>
   </form>
   
   <a href="patient_id.php">Check Patient Id</a>

</div>
</body>
</html>
