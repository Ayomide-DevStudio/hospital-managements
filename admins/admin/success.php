<?php
include("connection.php");
include("functions.php");
session_start();
$user_data = check_login($conn);
// if (isset($user_data)){
//     ($_SESSION['name'] = $rows['name']);}

echo '<div class="container">';
    //get the success message type from url
    if (isset($_GET['type'])) {
        $success_type = $_GET['type'];
            //generate appropriate success msg
    switch ($success_type) {
        case 'suspended';
            $message = "<h1>Your account has been temporarily suspended!</h2><h3>Due to failed attempt to select appropriate designation.</h3>
            <h3>Please contact your Admin to re-activate your account</h3>";
        break;
        case 'activated';
            $message = "<h1>Staff account has been Activated successfully!</h2> Click<a href='admin_welcome.php'>Go Home</a>";
        break;
        case 'registered';
            $message = "<h1>Staff  has been registered successfully!</h2> Click<a href='edit.php'>Go Home</a>";
        break;
        case 'deleted';
        $message = "<h1>Patient  account has been Deleted successfully!</h2> Click<a href='delete_profile_patients.php'>Go Back</a>";
        break;
        case 'password_reset';
            $message = "<h1>Staff password reset successful!</h2> <a href='register_staff.php'>Go Back</a>";
        break;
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
            window.location.href = 'staff_login.php';
        }, 10000);
    </script>
</head>
<body>
    <div class="container">
       
    </div>
</body>
</html>