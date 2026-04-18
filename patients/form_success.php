<?php
include("connection.php");
include("functions.php");
session_start();
$user_data = check_login($conn);
// if (!$user_data){
//     header("HTTP/1.1 404 Not Found");
//     include('404.php');
//     exit();
// }
// if (isset($user_data)){
//     ($_SESSION['name'] = $rows['name']);}

echo '<div class="container">';
    //get the success message type from url
    if (isset($_GET['type'])) {
        $success_type = $_GET['type'];
            //generate appropriate success msg
    switch ($success_type) {
        case 'upload';
            $message = "Your Profile has been uploaded successfully.<b>Congrats!</b>";
            break;
        case 'edit';
            $message = "Your Profile has been Updated successfully.<b>Congrats!</b>";
            break;
        case 'generate';
            $message = "Your Hospital Id has been generated successfully!<script>window.location.href = 'generate_id.php'</script>";
            break;
        case 'created';
            $message = "<h1>Your secret question has been set.!</h1><a href='settings.php'>click to go back.</a> ";
            break;
            case 'changed';
            $message = "<h1>Your password has been changed successfully!</h1><a href='index.php'>click to sign in with your new password.</a> </h1>";
            break;
            case 'treatment_appointment';
            $message = "<h1>Patient treatment appointment has been submitted successfully!</h1>";
            break;
            case 'referred';
            $message = "<h1>Patient has been referred successfully!</h1>";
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
            window.location.href = 'profile.php';
        }, 5000);
    </script>
</head>
<body>
    <div class="container">
       
    </div>
</body>
</html>