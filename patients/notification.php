<?php

include("connection.php");
include("functions.php");
session_start();

sleep(2);
 //check if the user is logged in with the right credentials
 if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$email = $_SESSION['is_logged_in_patient'];



//integrate the new notification alert code
function getUnreadNotificationCount($email){
    //fetch unread notifications count
    return rand(1,10);
}

$email = 'null';

$unreadCount = getUnreadNotificationCount($email);





?>


<!DOCTYPE html>
<html>
<head>
<script src="https://ajax.googleapis.com/ajax/libs/ jquery/3.6.0/ jquery.min.js"></script>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="400000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
    <title>Notifications</title>
    <script>
        setTimeout(function() {
            window.location.href = 'welcome.php';
        }, 150000);
    </script>
</head>
<body>
    

<center>
    <div class="container">
        <table border="0">  
            <?php 
            if ($unreadCount > 0) {
            echo "<br><br><br>";
            echo "<span style='color:red;'>&#8226;</span>";
            echo ' <tr>
            <td colspan="2">
                <p class="header-text">You have $unreadCount new notification(s)</p>
               
            </td>
        </tr>';
            echo '   <tr>
            <td>
            <a href="viewnotifications.php"><input type="submit" value="EDIT YOUR PROFILE" class="login-btn btn-primary-soft btn" ></a>
            </td>
        </tr>
        <td>
        <a href="welcome.php" class="hover-link1 non-style-link">
                <input type="submit"style="width:20%!important;" value="Back" class="login-btn btn-primary btn">
            </a>
            </td>';
            } else{
                if($unreadCount === 0){
                    echo "You have read all notifications";
                } else {
                    echo "You have no new notifications";
                }
                
            }
            ?>               
         
           

</table>
</div>
</center>
   

</body>
</html>