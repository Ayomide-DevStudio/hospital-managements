<?php
include("connection.php");
include("functions.php");
session_start();
$user_data = check_login($conn);
if (!$user_data){
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
  //check if the user is logged in with the right credentials
  if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$name = $_SESSION['staff_name'];

echo '<div class="container">';
    //get the success message type from url
    if (isset($_GET['type'])) {
        $success_type = $_GET['type'];
            //generate appropriate success msg
    switch ($success_type) {
        case 'appointment';
            $message = "Appointment Request For Patients Has Been Submitted Successfully!, <p>Weldone Nurse!</p> ";
            break;
        case 'update';
            $message = "Patient's Profile Updated successfully !";
            break;
        case 'discharge';
            $message = "Patient discharged successfully!";
            break;
        case 'admit';
            $message = "<h1>Patient has been Admitted successfully!</h1>";
            break;
        case 'treatment';
            $message = "<h1>Treatment appointment successfully scheduled!</h1>";
            break;
        case 'treatment_appointment';
            $message = "<h1>Patient treatment appointment has been submitted successfully!</h1>";
            break;
        case 'suspended';
            $message = "<h1>Your account has been temporarily suspended!</h2>,<h3>due to failed attempt to select appropriate designation.</h3> <p>click to <a href='../staff_login.php'>login</a></p>";
        default;
        $message = "Successfully done";
        break;
    } 
    
    } else {
        $message = "Success!";
    }
//display the success message

echo "<h1>{$message}</h1>";


echo "</div>"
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
    <style>
         @media screen and (max-width: 600px) {
             .container{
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
    <title>Success</title>
    <script>
        setTimeout(function() {
            window.location.href = 'welcome_nurse.php';
        }, 5000);
    </script>
</head>
<body>
    <div class="container">
       
    </div>
</body>
</html>