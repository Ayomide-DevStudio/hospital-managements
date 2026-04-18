<?php 
include("connection.php");
include_once("functions.php");
session_start();
sleep(2);

 require_once("warning.php");
    

    //check if the user is logged in with the right credentials
   
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'Patient') {
    // If the user is not of type 'Patient', redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
if ((!isset($_SESSION['is_logged_in_patient']))  || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
    $fname = $_SESSION['fname'];
    $lname = $_SESSION['lname'];
    

 ?>
<!DOCTYPE html>
<html>
<head>
    <style>
        .container{
            animation: transitionIn-X 0.5s;
        }
        body{
            background-color: #606060FF !important;
        }
    </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="400000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
    <title>My Profile</title>
</head>
<body>
<center>
    <div class="container">
        <table border="0">
        <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top: 30px!important;">Click to upload your profile</p>
                    <p class="sub-text">Add Your Personal Details to Continue</p>
                </td>
            </tr>
            <tr>
                <td>
                    <a href="profile_upload.php"><input type="submit" value="UPLOAD PROFILE" class="login-btn btn-primary-soft btn" ></a>
                </td>
    
            </tr>

            <tr>
                <td colspan="2">
                    <p class="header-text">Click to view your data</p>
                    <p class="sub-text">(NB: To view your profile, your name must match the one yo registered with.)</p>
                </td>
            </tr>
            <tr>
                <td>
                <a href="viewbio.php"><input type="submit" value="VIEW PROFILE" class="login-btn btn-primary-soft btn" ></a>
                </td>

            </tr>

            <tr>
                <td colspan="2">
                    <p class="header-text">Click to edit your profile</p>
                    <!-- <p class="sub-text">(NB: To view your profile, your name must match the one yo registered with.)</p> -->
                </td>
            </tr>
            <tr>
                <td>
                <a href="editprofile.php"><input type="submit" value="EDIT YOUR PROFILE" class="login-btn btn-primary-soft btn" ></a>
                </td>
            </tr>
            <td>
            <a href="welcome.php" class="hover-link1 non-style-link">
                    <input type="submit"style="width:20%!important;" value="Back" class="login-btn btn-primary btn">
                </a>
                </td>

</table>

</div>
</center>
</body>
</html>