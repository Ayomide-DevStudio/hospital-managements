<?php 
include("connection.php");
include_once("functions.php");
session_start();
sleep(2);


    
 //check if the user is logged in with the right credentials
 if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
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
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
    <title>Edit</title>
</head>
<body>
<center>
    <div class="container">
        <table border="0">
        <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top: 30px!important;">Register Staff</p>
                    <!-- <p class="sub-text">Add Your Personal Details to Continue</p> -->
                </td>
            </tr>
            <tr>
                <td>
                    <a href="register_staff.php"><input type="submit" value="REGISTER STAFF" class="login-btn btn-primary-soft btn" ></a>
                </td>
    
            </tr>

            <tr>
                <td colspan="2">
                    <p class="header-text">Notify Patient</p>
                    <!-- <p class="sub-text">(NB: To view your profile, your name must match the one yo registered with.)
                    </p> -->
                </td>
            </tr>
            <tr>
                <td>
                <a href="notify_patient.php"><input type="submit" value="NOTIFY PATIENT" class="login-btn btn-primary-soft btn" ></a>
                </td>

            </tr>

            <tr>
                <td colspan="2">
                    <p class="header-text">View Patient Bio</p>
                    <!-- <p class="sub-text">(NB: To view your profile, your name must match the one yo registered with.)</p> -->
                </td>
            </tr>
            <tr>
                <td>
                <a href="view_bio.php"><input type="submit" value="VIEW PATIENT BIO" class="login-btn btn-primary-soft btn" ></a>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <p class="header-text">Delete patients account</p>
                    <!-- <p class="sub-text">(NB: To view your profile, your name must match the one yo registered with.)</p> -->
                </td>
            </tr>
            <tr>
                <td>
                <a href="delete_profile_patients.php"><input type="submit" value="DELETE PATIENTS ACCOUNT" class="login-btn btn-primary-soft btn" ></a>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <p class="header-text">Delete staff </p>
                    <!-- <p class="sub-text">(NB: To view your profile, your name must match the one yo registered with.)</p> -->
                </td>
            </tr>
            <tr>
                <td>
                <a href="staffdelete.php"><input type="submit" value="DELETE STAFF PROFILE" class="login-btn btn-primary-soft btn" ></a>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <p class="header-text">View Patient Finance history</p>
                    <!-- <p class="sub-text">(NB: To view your profile, your name must match the one yo registered with.)</p> -->
                </td>
            </tr>
            <tr>
                <td>
                <a href="view_finance.php"><input type="submit" value="VIEW PATIENT FINANCE" class="login-btn btn-primary-soft btn" ></a>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <p class="header-text">Reset Patient's Account</p>
                    <!-- <p class="sub-text">(NB: To view your profile, your name must match the one yo registered with.)</p> -->
                </td>
            </tr>
            <tr>
                <td>
                <a href="reset_pAccount.php"><input type="submit" value="RESET PATIENT ACCOUNT" class="login-btn btn-primary-soft btn" ></a>
                </td>
            </tr>
            <td>
                <!-- <a href="admin_welcome.php" class="hover-link1 non-style-link">
                    <input type="submit"style="width:20%!important;" value="Back" class="login-btn btn-primary btn">
                </a> -->
                <a href="admin_welcome.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
            </td>

</table>

</div>
</center>
</body>
</html>